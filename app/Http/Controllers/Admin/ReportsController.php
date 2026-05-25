<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Query donations in date range
        $query = Donation::with(['user', 'campaign'])
            ->where('status', 'success')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        // Stats
        $totalDonasi = (float) $query->sum('amount');
        $totalDonatur = (int) $query->distinct('user_id')->count('user_id');
        $totalTransaksi = (int) $query->count();

        // Paginated items for table
        $donations = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalDonasi',
            'totalDonatur',
            'totalTransaksi',
            'donations'
        ));
    }

    public function export(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $donations = Donation::with(['user', 'campaign'])
            ->where('status', 'success')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('created_at', 'asc')
            ->get();

        $fileName = 'laporan-donasi-' . $startDate . '-to-' . $endDate . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=" . $fileName,
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($donations) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fputs($file, "\xEF\xBB\xBF");
            
            // CSV Header
            fputcsv($file, ['Tanggal', 'Campaign', 'Donatur', 'Jumlah (Rp)', 'Metode Pembayaran', 'Status']);

            foreach ($donations as $donation) {
                fputcsv($file, [
                    $donation->created_at->format('d/m/Y H:i'),
                    $donation->campaign->title ?? '-',
                    $donation->user->name ?? '-',
                    number_format($donation->amount, 0, '', ''),
                    $donation->payment_method,
                    'Sukses'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
