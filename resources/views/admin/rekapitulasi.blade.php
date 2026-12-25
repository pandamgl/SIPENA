@extends('layouts.admin')

@section('title', 'Rekapitulasi - SIPENA')

@push('styles')
    <style>
        /* Reset & Font Setup */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px 20px 40px;
        }

        .page-header h1 {
            font-size: 32px;
            color: #1a1a1a;
            font-weight: 600;
        }

        .btn-download-excel {
            background-color: #ff4d4f;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background-color 0.3s;
            text-decoration: none;
        }

        .btn-download-excel:hover {
            background-color: #d9363e;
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

        .data-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #e0e0e0;
            margin-bottom: 20px;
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

        .action-link {
            color: #0066cc;
            text-decoration: none;
            font-weight: 500;
        }

        .charts-container {
            display: flex;
            gap: 40px;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px dashed #e0e0e0;
        }

        .chart-box {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .chart-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #1a1a1a;
            text-align: center;
        }

        .canvas-container-pie {
            width: 100%;
            max-width: 350px;
        }

        .canvas-container-bar {
            width: 100%;
            max-width: 500px;
        }
    </style>
@endpush

@section('content')
    <!-- Header Halaman & Tombol Unduh Laporan -->
    <div class="page-header">
        <h1>Rekapitulasi</h1>
        <a href="{{ route('admin.rekapitulasi.export') }}" id="btnUnduhLaporan" class="btn-download-excel" title="Unduh Laporan (Excel / Spreadsheet)">
            <i class="fa-solid fa-file-excel"></i> Unduh Laporan
        </a>
    </div>

    <!-- Area Konten Utama -->
    <div class="table-panel">
        <h3 class="panel-title">Rentang Waktu</h3>

        <div class="table-controls-top">
            <div class="time-range-group">
                <select class="control-select" id="filterRentangRekap">
                    <option value="">Semua Waktu</option>
                    <option value="bulanan">Bulan Ini</option>
                    <option value="q1">Tri-wulan (Q1)</option>
                    <option value="q2">Tri-wulan (Q2)</option>
                    <option value="q3">Tri-wulan (Q3)</option>
                    <option value="q4">Tri-wulan (Q4)</option>
                </select>
            </div>
            <div>
                <select class="control-select" id="filterKategori">
                    <option value="">Filter Kategori</option>
                    @foreach($rekapData->pluck('kategori.nama_kategori')->filter()->unique() as $kat)
                        <option value="{{ $kat }}">{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Tabel Rekap Data -->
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
            <tbody id="rekapTableBody">
                @forelse($rekapData as $item)
                    <tr data-kategori="{{ $item->kategori->nama_kategori ?? '' }}" data-status="{{ $item->status }}" data-tanggal="{{ $item->created_at ? $item->created_at->format('Y-m-d') : '' }}">
                        <td>{{ $item->user->prodiUnit->nama_prodi_unit ?? '-' }}</td>
                        <td>{{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}</td>
                        <td>{{ $item->judul_berita }}</td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->status }}</td>
                        <td>
                            <a href="{{ route('admin.pengajuan.show', $item->id) }}" class="action-link">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #888; padding: 20px;">Belum ada data pengajuan berita.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- AREA GRAFIK (CHART.JS) -->
        <div class="charts-container">
            <div class="chart-box">
                <h4 class="chart-title">Pie Chart Kategori & Unit</h4>
                <div class="canvas-container-pie">
                    <canvas id="kategoriPieChart"></canvas>
                </div>
            </div>

            <div class="chart-box">
                <h4 class="chart-title">Grafik Status (Publish vs Rejected)</h4>
                <div class="canvas-container-bar">
                    <canvas id="statusBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @php
        $kategoriCounts = $rekapData->groupBy(fn($item) => $item->kategori->nama_kategori ?? 'Tanpa Kategori')->map->count();
        $pieLabels = $kategoriCounts->keys()->values();
        $pieValues = $kategoriCounts->values();

        $publishCount = $rekapData->filter(fn($item) => strtolower($item->status) === 'publish')->count();
        $rejectedCount = $rekapData->filter(fn($item) => strtolower($item->status) === 'rejected')->count();
    @endphp
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const pieLabels = @json($pieLabels);
        const pieValues = @json($pieValues);
        const publishCount = @json($publishCount);
        const rejectedCount = @json($rejectedCount);

        const pieCtx = document.getElementById('kategoriPieChart').getContext('2d');
        const pieChart = new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: pieLabels.length ? pieLabels : ['Belum ada data'],
                datasets: [{
                    data: pieValues.length ? pieValues : [1],
                    backgroundColor: pieValues.length ? ['#ff0055', '#2ed573', '#1e90ff', '#feca57', '#a55eea', '#ff7f50'] : ['#e0e0e0'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { family: 'Segoe UI' } }
                    }
                }
            }
        });

        const barCtx = document.getElementById('statusBarChart').getContext('2d');
        const barChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Publish', 'Rejected'],
                datasets: [{
                    label: 'Jumlah Berita',
                    data: [publishCount, rejectedCount],
                    backgroundColor: ['#2ed573', '#ff4d4f'],
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { display: false }
                    },
                    y: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Filter Kategori & Rentang Waktu pada tabel + update grafik
        const filterKategori = document.getElementById('filterKategori');
        const filterRentangRekap = document.getElementById('filterRentangRekap');

        function updateChartsFromVisibleRows() {
            const katCounts = {};
            let pubCount = 0;
            let rejCount = 0;

            document.querySelectorAll('#rekapTableBody tr[data-kategori]').forEach(row => {
                if (row.style.display === 'none') return;
                const kat = row.getAttribute('data-kategori') || 'Tanpa Kategori';
                const status = (row.getAttribute('data-status') || '').toLowerCase();

                katCounts[kat] = (katCounts[kat] || 0) + 1;
                if (status === 'publish') pubCount++;
                if (status === 'rejected') rejCount++;
            });

            const newLabels = Object.keys(katCounts);
            const newValues = Object.values(katCounts);
            const palette = ['#ff0055', '#2ed573', '#1e90ff', '#feca57', '#a55eea', '#ff7f50'];

            pieChart.data.labels = newLabels.length ? newLabels : ['Belum ada data'];
            pieChart.data.datasets[0].data = newValues.length ? newValues : [1];
            pieChart.data.datasets[0].backgroundColor = newValues.length
                ? newLabels.map((_, i) => palette[i % palette.length])
                : ['#e0e0e0'];
            pieChart.update();

            barChart.data.datasets[0].data = [pubCount, rejCount];
            barChart.update();
        }

        function filterRekapTable() {
            const selectedKat = filterKategori ? filterKategori.value : '';
            const selectedRentang = filterRentangRekap ? filterRentangRekap.value : '';
            const currentMonth = String(new Date().getMonth() + 1).padStart(2, '0');

            document.querySelectorAll('#rekapTableBody tr[data-kategori]').forEach(row => {
                const rowKat = row.getAttribute('data-kategori') || '';
                const rowTanggal = row.getAttribute('data-tanggal') || '';
                const rowMonth = rowTanggal.split('-')[1] || '';

                const matchKat = !selectedKat || rowKat === selectedKat;
                let matchRentang = true;

                if (selectedRentang === 'bulanan') {
                    matchRentang = rowMonth === currentMonth;
                } else if (selectedRentang === 'q1') {
                    matchRentang = ['01', '02', '03'].includes(rowMonth);
                } else if (selectedRentang === 'q2') {
                    matchRentang = ['04', '05', '06'].includes(rowMonth);
                } else if (selectedRentang === 'q3') {
                    matchRentang = ['07', '08', '09'].includes(rowMonth);
                } else if (selectedRentang === 'q4') {
                    matchRentang = ['10', '11', '12'].includes(rowMonth);
                }

                row.style.display = (matchKat && matchRentang) ? '' : 'none';
            });

            updateChartsFromVisibleRows();

            const btnUnduh = document.getElementById('btnUnduhLaporan');
            if (btnUnduh) {
                const baseUrl = "{{ route('admin.rekapitulasi.export') }}";
                const params = new URLSearchParams();
                if (selectedRentang) params.set('rentang', selectedRentang);
                if (selectedKat) params.set('kategori', selectedKat);
                const query = params.toString();
                btnUnduh.href = query ? `${baseUrl}?${query}` : baseUrl;
            }
        }

        if (filterKategori) filterKategori.addEventListener('change', filterRekapTable);
        if (filterRentangRekap) filterRentangRekap.addEventListener('change', filterRekapTable);
    </script>
@endpush