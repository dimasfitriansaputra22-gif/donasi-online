<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use App\Mail\DonationSuccessMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class DonationController extends Controller
{
    public function store(Request $request, Campaign $campaign)
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:10000'],
            'payment_method' => ['required', 'string'],
        ]);

        session([
            'donation_temp' => [
                'campaign_id' => $campaign->id,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'date' => now()->timezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
            ]
        ]);

        return redirect()->route('donation.confirm');
    }

    public function confirm()
    {
        $temp = session('donation_temp');
        if (!$temp) {
            return redirect()->route('home')->with('error', 'Silakan pilih campaign dan masukkan nominal donasi terlebih dahulu.');
        }

        $campaign = Campaign::findOrFail($temp['campaign_id']);

        return view('donation.confirm', [
            'campaign' => $campaign,
            'amount' => $temp['amount'],
            'payment_method' => $temp['payment_method'],
            'date' => $temp['date'],
        ]);
    }

    public function confirmSubmit()
    {
        $temp = session('donation_temp');
        if (!$temp) {
            return redirect()->route('home')->with('error', 'Sesi donasi Anda telah kedaluwarsa.');
        }

        $campaign = Campaign::findOrFail($temp['campaign_id']);
        
        $uniqueCode = null;
        if ($temp['payment_method'] === 'Transfer Bank') {
            $uniqueCode = rand(100, 999);
        }

        $donation = Donation::create([
            'user_id' => auth()->id(),
            'campaign_id' => $campaign->id,
            'amount' => $temp['amount'],
            'payment_method' => $temp['payment_method'],
            'unique_code' => $uniqueCode,
            'status' => 'pending',
        ]);

        session()->forget('donation_temp');

        return redirect()->route('donation.pay', $donation->id);
    }

    public function pay(Donation $donation)
    {
        if ($donation->user_id !== auth()->id()) {
            abort(403);
        }

        return view('donation.pay', compact('donation'));
    }

    public function payCheck(Donation $donation)
    {
        if ($donation->user_id !== auth()->id()) {
            abort(403);
        }

        if ($donation->status === 'pending') {
            $donation->update(['status' => 'success']);

            // Update current_amount di campaigns
            $donation->campaign->increment('current_amount', $donation->amount);

            // Kirim notifikasi email
            try {
                Mail::to($donation->user->email)->send(new DonationSuccessMail($donation));
            } catch (\Exception $e) {
                logger()->error('Gagal mengirim email donasi: ' . $e->getMessage());
            }
        }

        return redirect()->route('donation.success', $donation->id);
    }

    public function success(Donation $donation)
    {
        if ($donation->user_id !== auth()->id()) {
            abort(403);
        }

        if ($donation->status !== 'success') {
            return redirect()->route('donation.pay', $donation->id);
        }

        return view('donation.success', compact('donation'));
    }
}
