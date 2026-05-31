@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Riwayat Transaksi</h5>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-cart-plus me-1"></i>Transaksi Baru
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label mb-0 small">Dari</label></div>
            <div class="col-auto">
                <input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}">
            </div>
            <div class="col-auto"><label class="form-label mb-0 small">Sampai</label></div>
            <div class="col-auto">
                <input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Invoice</th><th>Tanggal</th>
                    <th>Pendapatan</th><th>Modal</th><th>Laba</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                <tr>
                    <td>{{ $transactions->firstItem() + $loop->index }}</td>
                    <td><code>{{ $t->invoice }}</code></td>
                    <td>{{ $t->transaction_date->format('d/m/Y') }}</td>
                    <td>Rp {{ number_format($t->total_amount, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($t->total_modal, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $t->profit >= 0 ? 'bg-success' : 'bg-danger' }}">
                            Rp {{ number_format($t->profit, 0, ',', '.') }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('transactions.show', $t) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('transactions.destroy', $t) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus transaksi?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer bg-white">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection