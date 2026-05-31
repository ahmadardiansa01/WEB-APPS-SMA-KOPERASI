<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Koperasi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; }

        .header { text-align: center; border-bottom: 2px solid #1e3a5f; padding-bottom: 10px; margin-bottom: 16px; }
        .header h2 { font-size: 15px; color: #1e3a5f; margin-bottom: 2px; }
        .header p  { font-size: 11px; color: #555; }

        .info-row { display: flex; justify-content: space-between; margin-bottom: 12px; }
        .info-box { background: #f0f4fa; border-left: 3px solid #1e3a5f; padding: 6px 10px; border-radius: 3px; width: 23%; }
        .info-box .label { font-size: 9px; color: #666; text-transform: uppercase; }
        .info-box .value { font-size: 12px; font-weight: bold; color: #1e3a5f; margin-top: 2px; }
        .info-box.green .value { color: #0f6e56; }

        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        thead tr { background: #1e3a5f; color: white; }
        thead th { padding: 7px 8px; text-align: left; font-size: 10px; }
        tbody tr:nth-child(even) { background: #f8f9fc; }
        tbody td { padding: 6px 8px; border-bottom: 1px solid #e8e8e8; }

        tfoot tr { background: #1D9E75; color: white; font-weight: bold; }
        tfoot td { padding: 7px 8px; }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .footer { margin-top: 20px; font-size: 10px; color: #888; text-align: center; border-top: 1px solid #ddd; padding-top: 8px; }

        .sign-area { margin-top: 30px; display: flex; justify-content: flex-end; }
        .sign-box { text-align: center; width: 180px; }
        .sign-box .sign-line { border-bottom: 1px solid #333; margin: 40px 0 4px; }
    </style>
</head>
<body>

<div class="header">
    <h2>LAPORAN LABA KOPERASI</h2>
    <p>SMA Negeri 18 Surabaya</p>
    <p>Periode: {{ \Carbon\Carbon::parse($from)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</p>
</div>

<div class="info-row">
    <div class="info-box">
        <div class="label">Total Transaksi</div>
        <div class="value">{{ $summary['total_transaksi'] }}</div>
    </div>
    <div class="info-box">
        <div class="label">Total Pendapatan</div>
        <div class="value">Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</div>
    </div>
    <div class="info-box">
        <div class="label">Total Modal</div>
        <div class="value">Rp {{ number_format($summary['total_modal'], 0, ',', '.') }}</div>
    </div>
    <div class="info-box green">
        <div class="label">Laba Bersih</div>
        <div class="value">Rp {{ number_format($summary['total_laba'], 0, ',', '.') }}</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th width="4%">No</th>
            <th width="20%">Invoice</th>
            <th width="12%">Tanggal</th>
            <th width="20%" class="text-right">Pendapatan</th>
            <th width="18%" class="text-right">Modal</th>
            <th width="18%" class="text-right">Laba</th>
            <th width="8%" class="text-center">Ket</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $i => $t)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $t->invoice }}</td>
            <td>{{ \Carbon\Carbon::parse($t->transaction_date)->format('d/m/Y') }}</td>
            <td class="text-right">Rp {{ number_format($t->total_amount, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($t->total_modal, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($t->profit, 0, ',', '.') }}</td>
            <td class="text-center">{{ $t->note ? 'Ada' : '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center" style="padding:16px;color:#888;">
                Tidak ada transaksi pada periode ini.
            </td>
        </tr>
        @endforelse
    </tbody>
    @if($transactions->count() > 0)
    <tfoot>
        <tr>
            <td colspan="3">TOTAL</td>
            <td class="text-right">Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($summary['total_modal'], 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($summary['total_laba'], 0, ',', '.') }}</td>
            <td></td>
        </tr>
    </tfoot>
    @endif
</table>

<div class="sign-area">
    <div class="sign-box">
        <p>Surabaya, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}</p>
        <div class="sign-line"></div>
        <p><strong>Penanggung Jawab Koperasi</strong></p>
    </div>
</div>

<div class="footer">
    Dicetak pada {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} &mdash; Sistem Koperasi SMAN 18 Surabaya
</div>

</body>
</html>