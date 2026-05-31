<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    private function getDateRange(Request $request): array
    {
        return [
            $request->from ?? now()->startOfMonth()->toDateString(),
            $request->to   ?? now()->toDateString(),
        ];
    }

    private function getSummary($transactions): array
    {
        return [
            'total_pendapatan' => $transactions->sum('total_amount'),
            'total_modal'      => $transactions->sum('total_modal'),
            'total_laba'       => $transactions->sum('profit'),
            'total_transaksi'  => $transactions->count(),
        ];
    }

    public function index(Request $request)
    {
        [$from, $to] = $this->getDateRange($request);

        $transactions = Transaction::with('details.product')
            ->whereBetween('transaction_date', [$from, $to])
            ->latest()
            ->get();

        $summary = $this->getSummary($transactions);

        return view('reports.index', compact('transactions', 'summary', 'from', 'to'));
    }

    public function exportPdf(Request $request)
    {
        [$from, $to] = $this->getDateRange($request);

        $transactions = Transaction::whereBetween('transaction_date', [$from, $to])
            ->latest()
            ->get();

        $summary = $this->getSummary($transactions);

        $pdf = Pdf::loadView('reports.pdf', compact('transactions', 'summary', 'from', 'to'))
            ->setPaper('a4', 'landscape');

        $filename = 'laporan-laba-' . $from . '-sd-' . $to . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        [$from, $to] = $this->getDateRange($request);

        $filename = 'laporan-laba-' . $from . '-sd-' . $to . '.xlsx';

        return Excel::download(new LaporanExport($from, $to), $filename);
    }
}