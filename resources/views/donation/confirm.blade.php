@extends('layouts.app')
@section('title', 'Konfirmasi Donasi')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <!-- Breadcrumbs -->
    <div class="mb-6 text-sm text-gray-500 text-center md:text-left">
        <a href="{{ route('home') }}" class="hover:text-blue-700">Beranda</a> &rsaquo;
        <a href="{{ route('campaign.show', $campaign->slug) }}" class="hover:text-blue-700">Campaign</a> &rsaquo;
        <span class="text-gray-800 font-medium">Konfirmasi Donasi</span>
    </div>

    <!-- Stepper -->
    <div class="mb-10">
        <div class="flex items-center justify-between max-w-xl mx-auto">
            <!-- Step 1 -->
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 rounded-full gradient-primary flex items-center justify-center text-white text-sm font-semibold">
                    <i class="fa-solid fa-check"></i>
                </div>
                <span class="text-xs font-semibold text-blue-700 mt-2">Pilih Donasi</span>
            </div>
            
            <div class="h-1 flex-1 bg-blue-600 mx-2 -mt-6"></div>

            <!-- Step 2 -->
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 rounded-full text-white flex items-center justify-center text-sm font-semibold" style="background-color: #7e3af2; box-shadow: 0 0 0 4px rgba(126, 58, 242, 0.15);">
                    2
                </div>
                <span class="text-xs font-semibold text-purple-700 mt-2">Konfirmasi</span>
            </div>

            <div class="h-1 flex-1 bg-gray-200 mx-2 -mt-6"></div>

            <!-- Step 3 -->
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center text-sm font-semibold">
                    3
                </div>
                <span class="text-xs font-medium text-gray-400 mt-2">Pembayaran</span>
            </div>

            <div class="h-1 flex-1 bg-gray-200 mx-2 -mt-6"></div>

            <!-- Step 4 -->
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center text-sm font-semibold">
                    4
                </div>
                <span class="text-xs font-medium text-gray-400 mt-2">Selesai</span>
            </div>
        </div>
    </div>

    <!-- Confirmation Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <div class="border-b border-gray-100 pb-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 text-center">Detail Donasi Anda</h2>
            <p class="text-sm text-gray-500 text-center mt-1">Review ulang rincian donasi Anda sebelum melanjutkan ke pembayaran.</p>
        </div>

        <div class="space-y-4">
            <!-- Details Grid/Table -->
            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <tbody>
                        <tr class="border-b border-gray-100">
                            <td class="px-5 py-4 text-gray-500 font-medium">Campaign</td>
                            <td class="px-5 py-4 text-gray-800 font-semibold text-right md:text-left">{{ $campaign->title }}</td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="px-5 py-4 text-gray-500 font-medium">Donatur</td>
                            <td class="px-5 py-4 text-gray-800 font-semibold text-right md:text-left">{{ auth()->user()->name }}</td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="px-5 py-4 text-gray-500 font-medium">Email</td>
                            <td class="px-5 py-4 text-gray-800 font-semibold text-right md:text-left">{{ auth()->user()->email }}</td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="px-5 py-4 text-gray-500 font-medium">Nominal</td>
                            <td class="px-5 py-4 text-gray-800 font-semibold text-right md:text-left">Rp {{ number_format($amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="px-5 py-4 text-gray-500 font-medium">Metode Pembayaran</td>
                            <td class="px-5 py-4 text-gray-800 font-semibold text-right md:text-left">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700">
                                    @if($payment_method === 'Transfer Bank')
                                        <i class="fa-solid fa-building-columns"></i>
                                    @elseif($payment_method === 'QRIS')
                                        <i class="fa-solid fa-qrcode"></i>
                                    @elseif($payment_method === 'E-Wallet')
                                        <i class="fa-solid fa-mobile-screen"></i>
                                    @else
                                        <i class="fa-solid fa-credit-card"></i>
                                    @endif
                                    {{ $payment_method }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4 text-gray-500 font-medium">Tanggal</td>
                            <td class="px-5 py-4 text-gray-800 font-semibold text-right md:text-left">{{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y, H:i') }} WIB</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Total Donasi Box -->
            <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-5 flex items-center justify-between">
                <span class="text-sm font-semibold text-blue-800">Total Donasi</span>
                <span class="text-xl font-bold bg-gradient-to-r from-blue-700 to-purple-600 bg-clip-text text-transparent">Rp {{ number_format($amount, 0, ',', '.') }}</span>
            </div>

            <!-- Form submission buttons -->
            <form action="{{ route('donation.confirm.submit') }}" method="POST" class="pt-4 space-y-3">
                @csrf
                <button type="submit" class="w-full py-3.5 rounded-xl text-white font-bold text-sm btn-primary flex items-center justify-center gap-2 shadow-md">
                    <i class="fa-solid fa-lock text-xs"></i> Lanjutkan ke Pembayaran
                </button>
                <a href="{{ route('campaign.show', $campaign->slug) }}" class="block w-full text-center py-3 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold text-sm transition-colors">
                    &larr; Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
