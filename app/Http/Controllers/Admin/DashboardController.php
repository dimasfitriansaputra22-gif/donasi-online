<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDonasi = Donation::where('status', 'success')->sum('amount');
        $totalDonatur = User::where('role', 'user')->count();
        $totalCampaign = Campaign::count();
        $donasiBulanIni = Donation::where('status', 'success')
            ->whereMonth('created_at', now()->month)
            ->sum('amount');

        $recentDonations = Donation::with(['user', 'campaign'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $campaigns = Campaign::withCount('donations')->orderBy('current_amount', 'desc')->get();

        // Data for chart (last 6 months)
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $chartData[] = [
                'month' => $month->format('M'),
                'amount' => Donation::where('status', 'success')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->sum('amount'),
            ];
        }

        return view('admin.dashboard', compact(
            'totalDonasi', 'totalDonatur', 'totalCampaign',
            'donasiBulanIni', 'recentDonations', 'campaigns', 'chartData'
        ));
    }
}
