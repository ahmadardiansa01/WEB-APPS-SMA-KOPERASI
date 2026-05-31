@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h5 class="fw-bold mb-0">Detail Transaksi — {{ $transaction->invoice }}</h5>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Item Produk</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th><th>Produk</th><th>Harga Jual</th>
                            <th>Qty</th><th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction->details as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $d->product->name }}</td>
                            <td>Rp {{ number_format($d->sell_price, 0, ',', '.') }}</td>
                            <td>{{ $d->qty }} {{ $d->product->unit }}</td>
                            <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Ringkasan</div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr>
                        <td class="text-muted">Invoice</td>
                        <td><code>{{ $transaction->invoice }}</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td>{{ $transaction->transaction_date->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total Pendapatan</td>
                        <td>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total Modal</td>
                        <td>Rp {{ number_format($transaction->total_modal, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="table-success">
                        <td class="fw-bold">Laba</td>
                        <td class="fw-bold text-success">
                            Rp {{ number_format($transaction->profit, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
                @if($transaction->note)
                <div class="mt-2 small text-muted">
                    <strong>Catatan:</strong> {{ $transaction->note }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection