@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Laporan Laba Koperasi</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.export.pdf', ['from' => $from, 'to' => $to]) }}"
           class="btn btn-sm btn-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
        <a href="{{ route('reports.export.excel', ['from' => $from, 'to' => $to]) }}"
           class="btn btn-sm btn-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
        </a>
    </div>
</div>

{{-- Filter Periode --}}
<div class="card mb-4">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <label class="form-label mb-0 small fw-semibold">Periode</label>
            </div>
            <div class="col-auto">
                <input type="date" name="from" class="form-control form-control-sm"
                       value="{{ $from }}">
            </div>
            <div class="col-auto">
                <span class="small text-muted">–</span>
            </div>
            <div class="col-auto">
                <input type="date" name="to" class="form-control form-control-sm"
                       value="{{ $to }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-search me-1"></i>Tampilkan
                </button>
                <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Kartu Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;background:#e6f1fb;border-radius:12px;
                            display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-receipt fs-5 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Transaksi</div>
                    <div class="fs-4 fw-bold text-primary">
                        {{ $summary['total_transaksi'] }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;background:#eaf3de;border-radius:12px;
                            display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-cash-stack fs-5 text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pendapatan</div>
                    <div class="fs-6 fw-bold">
                        Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;background:#faeeda;border-radius:12px;
                            display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-box-seam fs-5 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Modal</div>
                    <div class="fs-6 fw-bold text-warning">
                        Rp {{ number_format($summary['total_modal'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;background:#e1f5ee;border-radius:12px;
                            display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-graph-up-arrow fs-5" style="color:#0f6e56;"></i>
                </div>
                <div>
                    <div class="text-muted small">Laba Bersih</div>
                    <div class="fs-6 fw-bold" style="color:#0f6e56;">
                        Rp {{ number_format($summary['total_laba'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Detail Transaksi --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-semibold">
            <i class="bi bi-table me-1 text-muted"></i>Detail Transaksi
        </span>
        <span class="badge bg-secondary">
            {{ \Carbon\Carbon::parse($from)->format('d M Y') }}
            –
            {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th class="text-end">Pendapatan</th>
                        <th class="text-end">Modal</th>
                        <th class="text-end pe-3">Laba</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                    <tr>
                        <td class="ps-3 text-muted small">{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('transactions.show', $t) }}"
                               class="text-decoration-none">
                                <code>{{ $t->invoice }}</code>
                            </a>
                        </td>
                        <td class="small">
                            {{ $t->transaction_date->format('d M Y') }}
                        </td>
                        <td class="text-end small">
                            Rp {{ number_format($t->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="text-end small">
                            Rp {{ number_format($t->total_modal, 0, ',', '.') }}
                        </td>
                        <td class="text-end pe-3">
                            @if($t->profit >= 0)
                                <span class="badge"
                                      style="background:#e1f5ee;color:#0f6e56;font-size:12px;">
                                    Rp {{ number_format($t->profit, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger"
                                      style="font-size:12px;">
                                    Rp {{ number_format($t->profit, 0, ',', '.') }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                            Tidak ada transaksi pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

                @if($transactions->count() > 0)
                <tfoot>
                    <tr style="background:#1e3a5f;color:white;">
                        <td colspan="3" class="ps-3 fw-bold">TOTAL PERIODE INI</td>
                        <td class="text-end fw-bold">
                            Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}
                        </td>
                        <td class="text-end fw-bold">
                            Rp {{ number_format($summary['total_modal'], 0, ',', '.') }}
                        </td>
                        <td class="text-end pe-3 fw-bold" style="color:#9FE1CB;">
                            Rp {{ number_format($summary['total_laba'], 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    @if($transactions->count() > 0)
    <div class="card-footer bg-white text-muted small py-2">
        <i class="bi bi-info-circle me-1"></i>
        Klik invoice untuk melihat detail transaksi.
        Data dicetak pada {{ \Carbon\Carbon::now()->format('d M Y, H:i') }} WIB.
    </div>
    @endif
</div>
@endsection