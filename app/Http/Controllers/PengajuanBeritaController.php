<?php

namespace App\Http\Controllers;

use App\Models\PengajuanBerita;
use App\Models\KategoriBerita;
use App\Models\ProdiUnit;
use App\Models\LogAksiAdmin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Rules\RecaptchaV2;

class PengajuanBeritaController extends Controller
{
    // Dashboard User
    public function userDashboard()
    {
        $userId = Auth::id() ?? 1;

        // Count antrean pengajuan: hanya pengajuan user yang masih berstatus 'In Review'
        // Jika sudah direview oleh admin (In Progress, Publish, atau Rejected), otomatis berkurang / jadi 0
        $antrianCount = PengajuanBerita::where('user_id', $userId)
            ->where('status', 'In Review')
            ->count();

        // Count publikasi berita: pengajuan milik user yang sudah publish
        $publikasiCount = PengajuanBerita::where('user_id', $userId)
            ->where('status', 'Publish')
            ->count();

        return view('user.dashboard', compact('antrianCount', 'publikasiCount'));
    }

    // Form Pengajuan Berita (User)
    public function create()
    {
        $prodiList = ProdiUnit::all();
        $kategoriList = KategoriBerita::all();
        return view('user.pengajuan', compact('prodiList', 'kategoriList'));
    }

    // Simpan Pengajuan Baru dari User
    public function store(Request $request)
    {
        $request->validate([
            'judul_berita' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_berita,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'narasi_berita' => 'required|string',
            'link_dokumentasi' => 'required|url',
            'kontak_person' => 'required|string|max:15',
        ]);

        PengajuanBerita::create([
            'user_id' => Auth::id() ?? 1,
            'judul_berita' => $request->judul_berita,
            'kategori_id' => $request->kategori_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'narasi_berita' => $request->narasi_berita,
            'link_dokumentasi' => $request->link_dokumentasi,
            'kontak_person' => $request->kontak_person,
            'status' => 'In Review',
        ]);

        return redirect()->route('user.monitoring')->with('success', 'Pengajuan berita berhasil dikirim!');
    }

    // Monitoring Status (User)
    public function monitoring()
    {
        $pengajuan = PengajuanBerita::with(['kategori', 'logAksi'])
            ->where('user_id', Auth::id() ?? 1)
            ->latest()
            ->paginate(10);

        $kategoriList = KategoriBerita::orderBy('nama_kategori')->get();

        return view('user.monitoring', compact('pengajuan', 'kategoriList'));
    }

    // Dashboard Admin
    public function adminDashboard()
    {
        $antreanCount = PengajuanBerita::where('status', 'In Review')->count();
        $publikasiCount = PengajuanBerita::where('status', 'Publish')->count();
        $masukCount = PengajuanBerita::count();

        $antreanList = PengajuanBerita::with(['user.prodiUnit', 'kategori'])
            ->where('status', 'In Review')
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact('antreanCount', 'publikasiCount', 'masukCount', 'antreanList'));
    }

    // Kelola Pengajuan (Admin)
    public function index()
    {
        $pengajuanList = PengajuanBerita::with(['user.prodiUnit', 'kategori', 'logAksi'])->latest()->paginate(10);
        $kategoriList = KategoriBerita::all();
        $prodiList = ProdiUnit::all();

        return view('admin.kelola-pengajuan', compact('pengajuanList', 'kategoriList', 'prodiList'));
    }

    // Detail Pengajuan (Admin Read-Only)
    public function show($id)
    {
        $pengajuan = PengajuanBerita::with(['user.prodiUnit', 'kategori', 'logAksi'])->findOrFail($id);

        if ($pengajuan->status === 'In Review') {
            $pengajuan->status = 'In Progress';
            $pengajuan->save();
        }

        return view('admin.detail-pengajuan', compact('pengajuan'));
    }

    // Update Status Pengajuan & Catat Log (Admin)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:In Review,In Progress,Publish,Rejected',
            'link_publikasi' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $pengajuan = PengajuanBerita::findOrFail($id);
        $statusSebelumnya = $pengajuan->status;

        $updateData = [
            'status' => $request->status,
        ];

        if ($request->filled('link_publikasi')) {
            $updateData['link_publikasi'] = $request->link_publikasi;
        }

        $pengajuan->update($updateData);

        // Catat log perubahan status beserta alasan (catatan)
        LogAksiAdmin::create([
            'pengajuan_id' => $pengajuan->id,
            'admin_id' => Auth::id() ?? 1,
            'status_sebelumnya' => $statusSebelumnya,
            'status_baru' => $request->status,
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Status pengajuan berhasil diperbarui!');
    }

    // Tambah Berita Langsung oleh Admin (Langsung Publish)
    public function adminStore(Request $request)
    {
        $request->validate([
            'prodi_unit_id' => 'required|exists:prodi_unit,id',
            'judul_berita' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_berita,id',
            'tanggal_mulai' => 'nullable|date',
            'link_dokumentasi' => 'required|url',
            'link_publikasi' => 'nullable|url',
            'kontak_person' => 'nullable|string|max:15',
            'narasi_berita' => 'required|string',
        ]);

        $targetUserId = User::where('prodi_unit_id', $request->prodi_unit_id)->value('id') ?? Auth::id() ?? 1;
        $tanggal = $request->filled('tanggal_mulai') ? $request->tanggal_mulai : now()->toDateString();

        $pengajuan = PengajuanBerita::create([
            'user_id' => $targetUserId,
            'judul_berita' => $request->judul_berita,
            'kategori_id' => $request->kategori_id,
            'tanggal_mulai' => $tanggal,
            'tanggal_selesai' => $tanggal,
            'narasi_berita' => $request->narasi_berita,
            'link_dokumentasi' => $request->link_dokumentasi,
            'kontak_person' => $request->filled('kontak_person') ? $request->kontak_person : '-',
            'status' => 'Publish',
            'link_publikasi' => $request->link_publikasi,
        ]);

        LogAksiAdmin::create([
            'pengajuan_id' => $pengajuan->id,
            'admin_id' => Auth::id() ?? 1,
            'status_sebelumnya' => 'Publish',
            'status_baru' => 'Publish',
            'catatan' => 'Ditambahkan langsung oleh Admin.',
        ]);

        return back()->with('success', 'Berita publikasi berhasil ditambahkan!');
    }

    // Rekapitulasi Laporan (Admin)
    public function rekapitulasi()
    {
        $rekapData = PengajuanBerita::with(['user.prodiUnit', 'kategori'])->latest()->get();
        return view('admin.rekapitulasi', compact('rekapData'));
    }

    // Unduh Laporan Rekapitulasi (Excel SpreadsheetML .xls — rapi di Excel & Google Sheets tanpa perlu ekstensi zip)
    public function exportRekapitulasi(Request $request)
    {
        $rentang = $request->query('rentang', '');
        $kategori = $request->query('kategori', '');

        $data = PengajuanBerita::with(['user.prodiUnit', 'kategori', 'logAksi'])
            ->latest()
            ->get()
            ->filter(function ($item) use ($rentang, $kategori) {
                $matchKat = !$kategori || (($item->kategori->nama_kategori ?? '') === $kategori);

                $rowMonth = $item->created_at ? $item->created_at->format('m') : '';
                $currentMonth = now()->format('m');

                $matchRentang = match ($rentang) {
                    'bulanan' => $rowMonth === $currentMonth,
                    'q1' => in_array($rowMonth, ['01', '02', '03'], true),
                    'q2' => in_array($rowMonth, ['04', '05', '06'], true),
                    'q3' => in_array($rowMonth, ['07', '08', '09'], true),
                    'q4' => in_array($rowMonth, ['10', '11', '12'], true),
                    default => true,
                };

                return $matchKat && $matchRentang;
            })
            ->values();

        $filename = 'laporan-rekapitulasi-sipena-' . now()->format('Y-m-d') . '.xls';

        $esc = fn($value) => htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $headers = [
            ['label' => 'No', 'width' => 40],
            ['label' => 'Unit / Prodi', 'width' => 220],
            ['label' => 'Tanggal', 'width' => 90],
            ['label' => 'Judul Berita', 'width' => 240],
            ['label' => 'Kategori Berita', 'width' => 140],
            ['label' => 'Status', 'width' => 90],
            ['label' => 'Link Publikasi', 'width' => 190],
            ['label' => 'Alasan Penolakan', 'width' => 180],
            ['label' => 'Link Dokumentasi', 'width' => 220],
            ['label' => 'Kontak Person', 'width' => 120],
        ];

        return response()->streamDownload(function () use ($data, $headers, $esc) {
            echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            echo '<?mso-application progid="Excel.Sheet"?>' . "\n";
            echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
            echo ' xmlns:o="urn:schemas-microsoft-com:office:office"' . "\n";
            echo ' xmlns:x="urn:schemas-microsoft-com:office:excel"' . "\n";
            echo ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">' . "\n";
            echo ' <Styles>' . "\n";
            echo '  <Style ss:ID="Header">' . "\n";
            echo '   <Font ss:Bold="1" ss:Color="#FFFFFF" ss:Size="11"/>' . "\n";
            echo '   <Interior ss:Color="#343A40" ss:Pattern="Solid"/>' . "\n";
            echo '   <Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/>' . "\n";
            echo '   <Borders>' . "\n";
            echo '    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#212529"/>' . "\n";
            echo '    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#212529"/>' . "\n";
            echo '    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#212529"/>' . "\n";
            echo '    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#212529"/>' . "\n";
            echo '   </Borders>' . "\n";
            echo '  </Style>' . "\n";
            echo '  <Style ss:ID="Cell">' . "\n";
            echo '   <Alignment ss:Vertical="Center" ss:WrapText="1"/>' . "\n";
            echo '   <Borders>' . "\n";
            echo '    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#DDDDDD"/>' . "\n";
            echo '    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#DDDDDD"/>' . "\n";
            echo '    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#DDDDDD"/>' . "\n";
            echo '    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#DDDDDD"/>' . "\n";
            echo '   </Borders>' . "\n";
            echo '  </Style>' . "\n";
            echo '  <Style ss:ID="CellCenter">' . "\n";
            echo '   <Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/>' . "\n";
            echo '   <Borders>' . "\n";
            echo '    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#DDDDDD"/>' . "\n";
            echo '    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#DDDDDD"/>' . "\n";
            echo '    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#DDDDDD"/>' . "\n";
            echo '    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#DDDDDD"/>' . "\n";
            echo '   </Borders>' . "\n";
            echo '  </Style>' . "\n";
            echo ' </Styles>' . "\n";
            echo ' <Worksheet ss:Name="Rekapitulasi SIPENA">' . "\n";
            echo '  <Table>' . "\n";

            foreach ($headers as $h) {
                echo '   <Column ss:AutoFitWidth="0" ss:Width="' . $h['width'] . '"/>' . "\n";
            }

            echo '   <Row ss:Height="26">' . "\n";
            foreach ($headers as $h) {
                echo '    <Cell ss:StyleID="Header"><Data ss:Type="String">' . $esc($h['label']) . '</Data></Cell>' . "\n";
            }
            echo '   </Row>' . "\n";

            foreach ($data as $index => $item) {
                $rowCells = [
                    ['type' => 'Number', 'style' => 'CellCenter', 'value' => $index + 1],
                    ['type' => 'String', 'style' => 'Cell', 'value' => $item->user->prodiUnit->nama_prodi_unit ?? '-'],
                    ['type' => 'String', 'style' => 'CellCenter', 'value' => $item->created_at ? $item->created_at->format('d/m/Y') : '-'],
                    ['type' => 'String', 'style' => 'Cell', 'value' => $item->judul_berita],
                    ['type' => 'String', 'style' => 'Cell', 'value' => $item->kategori->nama_kategori ?? '-'],
                    ['type' => 'String', 'style' => 'CellCenter', 'value' => $item->status],
                    ['type' => 'String', 'style' => 'Cell', 'value' => $item->link_publikasi ?? '-'],
                    ['type' => 'String', 'style' => 'Cell', 'value' => $item->status === 'Rejected' ? ($item->alasan_reject ?? '-') : '-'],
                    ['type' => 'String', 'style' => 'Cell', 'value' => $item->link_dokumentasi ?? '-'],
                    ['type' => 'String', 'style' => 'CellCenter', 'value' => $item->kontak_person ?? '-'],
                ];

                echo '   <Row>' . "\n";
                foreach ($rowCells as $c) {
                    echo '    <Cell ss:StyleID="' . $c['style'] . '"><Data ss:Type="' . $c['type'] . '">' . $esc($c['value']) . '</Data></Cell>' . "\n";
                }
                echo '   </Row>' . "\n";
            }

            echo '  </Table>' . "\n";
            echo ' </Worksheet>' . "\n";
            echo '</Workbook>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }
}
