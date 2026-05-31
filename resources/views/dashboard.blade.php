@extends('layouts.app')

@section('content')
<h5 class="fw-bold mb-4">Dashboard Koperasi</h5>

{{-- Stat Cards dengan Shortcut --}}
<div class="row g-3 mb-4">

    {{-- Total Produk → ke halaman produk --}}
    <div class="col-md-3">
        <a href="{{ route('products.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div style="width:50px;height:50px;background:#e6f1fb;border-radius:12px;
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-box-seam fs-4 text-primary"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="text-muted small">Total Produk</div>
                        <div class="fs-3 fw-bold text-primary">{{ $totalProduk }}</div>
                    </div>
                    <i class="bi bi-arrow-right-circle text-primary stat-arrow fs-5"></i>
                </div>
            </div>
        </a>
    </div>

    {{-- Laba Hari Ini → ke transaksi baru --}}
    <div class="col-md-3">
        <a href="{{ route('transactions.create') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div style="width:50px;height:50px;background:#e1f5ee;border-radius:12px;
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-graph-up-arrow fs-4" style="color:#0f6e56;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="text-muted small">Laba Hari Ini</div>
                        <div class="fs-5 fw-bold" style="color:#0f6e56;">
                            Rp {{ number_format($labaHariIni, 0, ',', '.') }}
                        </div>
                        <div class="text-muted" style="font-size:11px;">
                            {{ $totalTransaksi }} transaksi
                        </div>
                    </div>
                    <i class="bi bi-arrow-right-circle stat-arrow fs-5" style="color:#0f6e56;"></i>
                </div>
            </div>
        </a>
    </div>

    {{-- Laba Bulan Ini → ke laporan --}}
    <div class="col-md-3">
        <a href="{{ route('reports.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div style="width:50px;height:50px;background:#faeeda;border-radius:12px;
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-calendar-month fs-4 text-warning"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="text-muted small">Laba Bulan Ini</div>
                        <div class="fs-5 fw-bold text-warning">
                            Rp {{ number_format($labaBulanIni, 0, ',', '.') }}
                        </div>
                    </div>
                    <i class="bi bi-arrow-right-circle text-warning stat-arrow fs-5"></i>
                </div>
            </div>
        </a>
    </div>

    {{-- Kategori → ke halaman kategori --}}
    <div class="col-md-3">
        <a href="{{ route('categories.index') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div style="width:50px;height:50px;background:#e6f1fb;border-radius:12px;
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-tags fs-4 text-info"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="text-muted small">Kategori</div>
                        <div class="fs-3 fw-bold text-info">{{ $totalKategori }}</div>
                    </div>
                    <i class="bi bi-arrow-right-circle text-info stat-arrow fs-5"></i>
                </div>
            </div>
        </a>
    </div>

</div>

{{-- Grafik Baris 1: Line Chart + Pie Chart --}}
<div class="row g-3 mb-3">

    {{-- Line Chart Harian / Bulanan --}}
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-3 pb-0 px-4">
                <div>
                    <div class="fw-semibold">Penjualan & Laba</div>
                    <div class="text-muted small">7 hari terakhir</div>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-primary" id="btnHarian" onclick="tampilHarian()">
                        Harian
                    </button>
                    <button class="btn btn-sm btn-outline-primary" id="btnBulanan" onclick="tampilBulanan()">
                        Bulanan
                    </button>
                </div>
            </div>
            <div class="card-body px-3 pb-3 pt-2">
                <canvas id="chartPenjualan" height="110"></canvas>
            </div>
        </div>
    </div>

    {{-- Doughnut Chart Kategori --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 pb-0 px-4">
                <div class="fw-semibold">Penjualan per Kategori</div>
                <div class="text-muted small">Bulan ini</div>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center pb-0">
                <div style="max-width:200px;width:100%;">
                    <canvas id="chartKategori"></canvas>
                </div>
            </div>
            <div class="px-4 pb-3 pt-2">
                @foreach($grafikKategori as $i => $kat)
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:10px;height:10px;border-radius:50%;flex-shrink:0;
                                    background:{{ ['#378ADD','#1D9E75','#EF9F27','#D85A30','#7F77DD'][$i % 5] }};">
                        </div>
                        <span class="small">{{ $kat->name }}</span>
                    </div>
                    <span class="badge bg-light text-dark small">
                        {{ $kat->total_terjual ?? 0 }} pcs
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Grafik Baris 2: Bar Chart Bulanan --}}
<div class="row g-3 mb-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3 pb-0 px-4">
                <div class="fw-semibold">Perbandingan Pendapatan vs Modal vs Laba</div>
                <div class="text-muted small">6 bulan terakhir</div>
            </div>
            <div class="card-body px-3 pb-3 pt-2">
                <canvas id="chartBulanan" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Stok Menipis --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold border-0 pt-3">
        <i class="bi bi-exclamation-triangle text-warning me-1"></i>Stok Menipis
        <span class="text-muted small ms-1">(stok &lt; 15)</span>
        <span class="badge bg-warning text-dark ms-1">{{ $stokMenipis->count() }}</span>
    </div>
    <div class="card-body p-0">
        @if($stokMenipis->isEmpty())
            <p class="text-muted text-center py-3 small">
                <i class="bi bi-check-circle text-success me-1"></i>Semua stok aman.
            </p>
        @else
            <table class="table table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stokMenipis as $p)
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $p->category->name }}</span>
                        </td>
                        <td>
                            <span class="badge bg-danger">{{ $p->stock }} {{ $p->unit }}</span>
                        </td>
                        <td>
                            <a href="{{ route('products.edit', $p) }}"
                               class="btn btn-sm btn-outline-primary">
                                Update Stok
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<style>
    .stat-card {
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(0,0,0,0.12) !important;
    }
    .stat-arrow {
        opacity: 0.2;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }
    .stat-card:hover .stat-arrow {
        opacity: 0.8;
        transform: translateX(3px);
    }
    .stat-card:active {
        transform: translateY(-1px);
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // ── Data dari Laravel ──────────────────────────────────────
    const dataHarian = {
        labels     : @json($grafikHarian->pluck('tanggal')),
        pendapatan : @json($grafikHarian->pluck('pendapatan')),
        laba       : @json($grafikHarian->pluck('laba')),
    };

    const dataBulanan = {
        labels     : @json($grafikBulanan->pluck('bulan')),
        pendapatan : @json($grafikBulanan->pluck('pendapatan')),
        modal      : @json($grafikBulanan->pluck('modal')),
        laba       : @json($grafikBulanan->pluck('laba')),
    };

    const dataKategori = {
        labels : @json($grafikKategori->pluck('name')),
        data   : @json($grafikKategori->pluck('total_terjual')),
    };

    const chartColors = ['#378ADD','#1D9E75','#EF9F27','#D85A30','#7F77DD'];

    // ── Chart 1: Line — Penjualan Harian ──────────────────────
    const ctxLine = document.getElementById('chartPenjualan').getContext('2d');

    const lineChart = new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: dataHarian.labels,
            datasets: [
                {
                    label               : 'Pendapatan',
                    data                : dataHarian.pendapatan,
                    borderColor         : '#378ADD',
                    backgroundColor     : 'rgba(55,138,221,0.08)',
                    borderWidth         : 2.5,
                    pointRadius         : 4,
                    pointBackgroundColor: '#378ADD',
                    tension             : 0.4,
                    fill                : true,
                },
                {
                    label               : 'Laba',
                    data                : dataHarian.laba,
                    borderColor         : '#1D9E75',
                    backgroundColor     : 'rgba(29,158,117,0.08)',
                    borderWidth         : 2.5,
                    pointRadius         : 4,
                    pointBackgroundColor: '#1D9E75',
                    tension             : 0.4,
                    fill                : true,
                },
            ],
        },
        options: {
            responsive  : true,
            interaction : { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'top',
                    labels  : { boxWidth: 12, font: { size: 12 } },
                },
                tooltip: {
                    callbacks: {
                        label: ctx => ' Rp ' + ctx.raw.toLocaleString('id-ID'),
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font    : { size: 11 },
                        callback: function(val) {
                            if (val >= 1000000000) return 'Rp ' + (val / 1000000000).toFixed(1) + 'M';
                            if (val >= 1000000)    return 'Rp ' + (val / 1000000).toFixed(1) + 'Jt';
                            if (val >= 1000)       return 'Rp ' + (val / 1000).toFixed(0) + 'rb';
                            return 'Rp ' + val;
                        },
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' },
                },
                x: {
                    ticks: { font: { size: 11 } },
                    grid : { display: false },
                },
            },
        },
    });

    // ── Toggle Harian / Bulanan ───────────────────────────────
    function tampilHarian() {
        lineChart.data.labels             = dataHarian.labels;
        lineChart.data.datasets[0].data   = dataHarian.pendapatan;
        lineChart.data.datasets[1].data   = dataHarian.laba;
        lineChart.update();
        document.getElementById('btnHarian').className  = 'btn btn-sm btn-primary';
        document.getElementById('btnBulanan').className = 'btn btn-sm btn-outline-primary';
    }

    function tampilBulanan() {
        lineChart.data.labels             = dataBulanan.labels;
        lineChart.data.datasets[0].data   = dataBulanan.pendapatan;
        lineChart.data.datasets[1].data   = dataBulanan.laba;
        lineChart.update();
        document.getElementById('btnHarian').className  = 'btn btn-sm btn-outline-primary';
        document.getElementById('btnBulanan').className = 'btn btn-sm btn-primary';
    }

    // ── Chart 2: Doughnut — Penjualan per Kategori ───────────
    const ctxPie = document.getElementById('chartKategori').getContext('2d');

    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels  : dataKategori.labels,
            datasets: [{
                data           : dataKategori.data,
                backgroundColor: chartColors,
                borderWidth    : 2,
                borderColor    : '#fff',
            }],
        },
        options: {
            responsive: true,
            cutout    : '65%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.label + ': ' + ctx.raw + ' pcs',
                    },
                },
            },
        },
    });

    // ── Chart 3: Bar — Bulanan (Pendapatan vs Modal vs Laba) ──
    const ctxBar = document.getElementById('chartBulanan').getContext('2d');

    const dataModalBulanan = @json($grafikBulanan->pluck('modal'));

    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels  : dataBulanan.labels,
            datasets: [
                {
                    label          : 'Pendapatan',
                    data           : dataBulanan.pendapatan,
                    backgroundColor: 'rgba(55,138,221,0.8)',
                    borderRadius   : 6,
                    borderSkipped  : false,
                },
                {
                    label          : 'Modal',
                    data           : dataModalBulanan,
                    backgroundColor: 'rgba(239,159,39,0.8)',
                    borderRadius   : 6,
                    borderSkipped  : false,
                },
                {
                    label          : 'Laba',
                    data           : dataBulanan.laba,
                    backgroundColor: 'rgba(29,158,117,0.85)',
                    borderRadius   : 6,
                    borderSkipped  : false,
                },
            ],
        },
        options: {
            responsive : true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    position: 'top',
                    labels  : { boxWidth: 12, font: { size: 12 } },
                },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.dataset.label + ': Rp ' + ctx.raw.toLocaleString('id-ID'),
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font    : { size: 11 },
                        callback: function(val) {
                            if (val >= 1000000000) return 'Rp ' + (val / 1000000000).toFixed(1) + 'M';
                            if (val >= 1000000)    return 'Rp ' + (val / 1000000).toFixed(1) + 'Jt';
                            if (val >= 1000)       return 'Rp ' + (val / 1000).toFixed(0) + 'rb';
                            return 'Rp ' + val;
                        },
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' },
                },
                x: {
                    ticks: { font: { size: 11 } },
                    grid : { display: false },
                },
            },
        },
    });
</script>
@endpush