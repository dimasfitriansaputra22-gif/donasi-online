<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;

class HomeController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::where('status', 'active')->orderBy('created_at', 'desc')->get();
        
        // Real data from donations table
        $totalDonasi = \App\Models\Donation::where('status', 'success')->sum('amount');
        $totalDonatur = \App\Models\Donation::where('status', 'success')->distinct('user_id')->count('user_id');
        $campaignAktif = $campaigns->count();
        
        // Dana Tersalurkan = total current_amount / total target_amount
        $totalTarget = Campaign::sum('target_amount');
        $totalTerkumpul = Campaign::sum('current_amount');
        $danaTersalurkan = $totalTarget > 0 ? round(($totalTerkumpul / $totalTarget) * 100) . '%' : '0%';

        return view('home', compact('campaigns', 'totalDonasi', 'totalDonatur', 'campaignAktif', 'danaTersalurkan'));
    }

    public function show(Campaign $campaign)
    {
        return view('campaign.show', compact('campaign'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $donations = $user->donations()->with('campaign')->orderBy('created_at', 'desc')->get();
        $totalDonasi = $donations->where('status', 'success')->sum('amount');
        $totalTransaksi = $donations->count();
        $campaignDidukung = $donations->unique('campaign_id')->count();

        return view('user.dashboard', compact('donations', 'totalDonasi', 'totalTransaksi', 'campaignDidukung'));
    }
}
