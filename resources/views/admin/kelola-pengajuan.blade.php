@extends('layouts.admin')

@section('title', 'Kelola Pengajuan - SIPENA')

@push('styles')
    <style>
        /* Reset & Font Setup */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
            color: #333;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background-color: #ffffff;
            border-right: 1px solid #e0e0e0;
            display: flex;
            flex-direction: column;
            padding-top: 40px;
            flex-shrink: 0;
            border-top-right-radius: 15px;
            border-bottom-right-radius: 15px;
            z-index: 10;
        }

        .profile-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .profile-circle {
            width: 120px;
            height: 120px;
            background-color: #e0e0e0;
            border-radius: 50%;
            margin: 0 auto 15px auto;
        }

        .profile-name {
            font-size: 16px;
            color: #1a1a1a;
            font-weight: 500;
        }

        .menu-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            color: #333;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .menu-item i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }

        .menu-item.active {
            background-color: #ffcdd2;
            color: #1a1a1a;
            border-top-right-radius: 25px;
            border-bottom-right-radius: 25px;
            margin-right: 10px;
        }

        .menu-item:hover:not(.active) {
            background-color: #f5f5f5;
            border-top-right-radius: 25px;
            border-bottom-right-radius: 25px;
            margin-right: 10px;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background-color: transparent;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 25px;
            padding: 20px 40px;
        }

        .bell-icon {
            font-size: 24px;
            color: #333;
            cursor: pointer;
        }

        .user-dropdown {
            display: flex;
            align-items: center;
            gap: 10px;
            background-color: #e0e0e0;
            padding: 8px 15px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 18px;
        }

        .page-header {
            padding: 0 40px 20px 40px;
        }

        .page-header h1 {
            font-size: 32px;
            color: #1a1a1a;
            font-weight: 600;
        }

        .table-panel {
            background-color: #ffffff;
            margin: 0 40px 40px 40px;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
            flex: 1;
        }

        .panel-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .table-controls-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .time-range-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .control-select,
        .control-input {
            padding: 8px 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            font-family: inherit;
        }

        .right-controls {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn-add {
            background-color: #e51b24;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-add:hover {
            background-color: #c4151e;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #e0e0e0;
        }

        .data-table th,
        .data-table td {
            padding: 15px;
            text-align: left;
            font-size: 14px;
            border-bottom: 1px solid #e0e0e0;
        }

        .data-table th {
            background-color: #343a40;
            color: #ffffff;
            font-weight: 500;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .status-select {
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            background-color: white;
            outline: none;
            font-weight: 500;
            width: 100%;
            cursor: pointer;
        }

        .action-link {
            color: #0066cc;
            text-decoration: none;
            font-weight: 500;
        }

        .action-link:hover {
            text-decoration: underline;
        }

        .btn-judul {
            color: #1a1a1a;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .btn-judul:hover {
            color: #e51b24;
        }

        .aksi-input-group {
            display: flex;
            gap: 5px;
        }

        .aksi-input-group input {
            flex: 1;
            padding: 6px 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 12px;
            outline: none;
        }

        .btn-save-aksi {
            background-color: #2ed573;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .pagination {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
            gap: 5px;
        }

        .page-btn {
            padding: 6px 12px;
            border: none;
            background-color: #e0e0e0;
            color: #333;
            font-size: 12px;
            cursor: pointer;
            border-radius: 4px;
        }

        .page-btn.active {
            background-color: #e51b24;
            color: white;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 20px;
            overflow-y: auto;
        }

        .modal-content {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            width: 600px;
            max-width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }

        .modal-title {
            font-size: 22px;
            margin-bottom: 25px;
            color: #1a1a1a;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
        }

        .modal-input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: inherit;
        }

        .modal-textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: inherit;
            min-height: 100px;
            resize: vertical;
        }

        .btn-submit-modal {
            background-color: #2ed573;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
            width: 100%;
        }
    </style>
@endpush

@section('content')
    <!-- Banner Judul Halaman -->
    <div class="page-header">
        <h1>Kelola Pengajuan</h1>
    </div>

    <!-- Area Konten Utama -->
    <div class="table-panel">
        @if(session('success'))
            <div style="background-color: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 14px;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div style="background-color: #fdecea; color: #c0392b; border: 1px solid #f5c6cb; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 14px;">
                @foreach($errors->all() as $error)
                    <div><i class="fa-solid fa-circle-exclamation"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <h3 class="panel-title">Rentang Waktu</h3>

        <div class="table-controls-top">
            <div class="time-range-group">
                <select class="control-select" id="filterBulanAdmin">
                    <option value="">Semua Bulan</option>
                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06">Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>
            </div>

            <div class="right-controls">
                <select class="control-select" id="filterKategoriAdmin">
                    <option value="">Semua Kategori</option>
                    @isset($kategoriList)
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->nama_kategori }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    @endisset
                </select>

                <select class="control-select" id="filterStatusAdmin">
                    <option value="">Semua Status</option>
                    <option value="In Review">In Review</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Publish">Publish</option>
                    <option value="Rejected">Rejected</option>
                </select>

                <button class="btn-add" id="btnTambahBerita">
                    <i class="fa-solid fa-plus"></i> Tambah Berita
                </button>
            </div>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Tanggal</th>
                    <th>Judul Berita</th>
                    <th>Kategori Berita</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tablePengajuanBody">
                @forelse($pengajuanList as $item)
                    <tr class="table-row-item" data-kategori="{{ $item->kategori->nama_kategori ?? '' }}" data-status="{{ $item->status }}" data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('Y-m-d') }}">
                        <td>{{ $item->user->prodiUnit->nama_prodi_unit ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.pengajuan.show', $item->id) }}" class="btn-judul">
                                {{ $item->judul_berita }}
                            </a>
                        </td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>
                            <form id="form-status-{{ $item->id }}" action="{{ route('admin.pengajuan.updateStatus', $item->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="status-select" 
                                    data-id="{{ $item->id }}" 
                                    data-current="{{ $item->status }}" 
                                    data-show-url="{{ route('admin.pengajuan.show', $item->id) }}" 
                                    data-link="{{ $item->link_publikasi ?? '' }}" 
                                    data-alasan="{{ $item->alasan_reject ?? '' }}">
                                    <option value="In Review" {{ $item->status == 'In Review' ? 'selected' : '' }}>In Review</option>
                                    <option value="In Progress" {{ $item->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Publish" {{ $item->status == 'Publish' ? 'selected' : '' }}>Publish</option>
                                    <option value="Rejected" {{ $item->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </form>
                        </td>
                        <td class="aksi-cell" id="aksi-cell-{{ $item->id }}">
                            <a href="{{ route('admin.pengajuan.show', $item->id) }}" class="action-link">Lihat / Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">Belum ada pengajuan berita masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $pengajuanList->links() }}
        </div>
    </div>

    <!-- OVERLAY TAMBAH BERITA ADMIN -->
    <div class="modal-overlay" id="modalTambahBerita">
        <div class="modal-content">
            <i class="fa-solid fa-xmark close-modal" id="closeModal"></i>
            <h2 class="modal-title">Tambah Berita Publikasi</h2>

            <form action="{{ route('admin.pengajuan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Prodi/Unit Asal</label>
                    <select name="prodi_unit_id" class="modal-input" required>
                        <option value="">Pilih Unit</option>
                        @isset($prodiList)
                            @foreach($prodiList as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_prodi_unit }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>
                <div class="form-group">
                    <label>Judul Berita</label>
                    <input type="text" name="judul_berita" class="modal-input" placeholder="Masukkan judul" required>
                </div>
                <div class="form-group">
                    <label>Kategori Berita</label>
                    <select name="kategori_id" class="modal-input" required>
                        <option value="">Pilih Kategori</option>
                        @isset($kategoriList)
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Kegiatan</label>
                    <input type="date" name="tanggal_mulai" class="modal-input" value="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label>Tautan Gambar / Dokumentasi (Link Drive)</label>
                    <input type="url" name="link_dokumentasi" class="modal-input" placeholder="https://drive.google.com/..." required>
                </div>
                <div class="form-group">
                    <label>Link Publikasi (Opsional)</label>
                    <input type="url" name="link_publikasi" class="modal-input" placeholder="https://...">
                </div>
                <div class="form-group">
                    <label>Kontak Person (Opsional)</label>
                    <input type="text" name="kontak_person" class="modal-input" placeholder="+628..." maxlength="15">
                </div>
                <div class="form-group">
                    <label>Isi/Narasi Singkat</label>
                    <textarea name="narasi_berita" class="modal-textarea" placeholder="Tuliskan berita..." required></textarea>
                </div>
                <button type="submit" class="btn-submit-modal">Langsung Publish</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const modal = document.getElementById("modalTambahBerita");
        const btnTambah = document.getElementById("btnTambahBerita");
        const btnClose = document.getElementById("closeModal");

        btnTambah.onclick = function () {
            modal.style.display = "flex";
        }

        btnClose.onclick = function () {
            modal.style.display = "none";
        }

        window.onclick = function (event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        const statusSelects = document.querySelectorAll('.status-select');

        function updateAksiCell(selectElement) {
            const id = selectElement.getAttribute('data-id');
            const showUrl = selectElement.getAttribute('data-show-url');
            const currentStatus = selectElement.getAttribute('data-current');
            const currentLink = selectElement.getAttribute('data-link') || '';
            const currentAlasan = selectElement.getAttribute('data-alasan') || '';
            const aksiCell = document.getElementById('aksi-cell-' + id);
            if (!aksiCell) return;

            const status = selectElement.value;

            if (status === 'Publish') {
                aksiCell.innerHTML = `
                    <div class="aksi-input-group">
                        <input type="url" name="link_publikasi" value="${currentLink}" placeholder="Masukkan Link Publikasi" title="Link Publikasi" form="form-status-${id}" required>
                        <button type="submit" form="form-status-${id}" class="btn-save-aksi" title="Simpan Publish"><i class="fa-solid fa-check"></i></button>
                    </div>
                `;
            } else if (status === 'Rejected') {
                aksiCell.innerHTML = `
                    <div class="aksi-input-group">
                        <input type="text" name="catatan" value="${currentAlasan}" placeholder="Masukkan Alasan Penolakan" title="Alasan Penolakan" form="form-status-${id}" required>
                        <button type="submit" form="form-status-${id}" class="btn-save-aksi" title="Simpan Penolakan"><i class="fa-solid fa-check"></i></button>
                    </div>
                `;
            } else if (status !== currentStatus) {
                aksiCell.innerHTML = `
                    <div class="aksi-input-group" style="align-items: center;">
                        <span style="font-size: 11px; color: #555;">Simpan?</span>
                        <button type="submit" form="form-status-${id}" class="btn-save-aksi" title="Simpan Status"><i class="fa-solid fa-check"></i></button>
                    </div>
                `;
            } else {
                aksiCell.innerHTML = `<a href="${showUrl}" class="action-link">Lihat / Edit</a>`;
            }
        }

        statusSelects.forEach(select => {
            select.addEventListener('change', function () {
                updateAksiCell(this);
            });
            updateAksiCell(select);
        });

        // Filter tabel admin berdasarkan kategori, status, dan bulan
        const filterKategoriAdmin = document.getElementById('filterKategoriAdmin');
        const filterStatusAdmin = document.getElementById('filterStatusAdmin');
        const filterBulanAdmin = document.getElementById('filterBulanAdmin');
        const tableRowsAdmin = document.querySelectorAll('.table-row-item');

        function filterAdminTable() {
            const selectedKat = (filterKategoriAdmin ? filterKategoriAdmin.value : '').toLowerCase();
            const selectedStatus = (filterStatusAdmin ? filterStatusAdmin.value : '').toLowerCase();
            const selectedBulan = filterBulanAdmin ? filterBulanAdmin.value : '';

            tableRowsAdmin.forEach(row => {
                const rowKat = (row.getAttribute('data-kategori') || '').toLowerCase();
                const rowStatus = (row.getAttribute('data-status') || '').toLowerCase();
                const rowTanggal = row.getAttribute('data-tanggal') || '';
                const rowBulan = rowTanggal.split('-')[1] || '';

                const matchKat = !selectedKat || rowKat.includes(selectedKat);
                const matchStatus = !selectedStatus || rowStatus === selectedStatus;
                const matchBulan = !selectedBulan || rowBulan === selectedBulan;

                if (matchKat && matchStatus && matchBulan) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        if (filterKategoriAdmin) filterKategoriAdmin.addEventListener('change', filterAdminTable);
        if (filterStatusAdmin) filterStatusAdmin.addEventListener('change', filterAdminTable);
        if (filterBulanAdmin) filterBulanAdmin.addEventListener('change', filterAdminTable);
    </script>
@endpush