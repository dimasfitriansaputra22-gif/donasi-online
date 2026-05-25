@extends('layouts.app')
@section('title', 'Dashboard Donatur')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Selamat datang, {{ auth()->user()->name }}! 👋</h1>
        <p class="text-gray-500 text-sm mt-1">Berikut ringkasan aktivitas donasi Anda.</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-gray-500">Total Donasi</span>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#1a56db,#7e3af2)">
                    <i class="fa-solid fa-wallet text-white text-sm"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-gray-800">Rp {{ number_format($totalDonasi, 0, ',', '.') }}</div>
            <div class="text-xs text-gray-400 mt-1">Donasi berhasil</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-gray-500">Total Transaksi</span>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-purple-100">
                    <i class="fa-solid fa-receipt text-purple-600 text-sm"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-gray-800">{{ $totalTransaksi }}</div>
            <div class="text-xs text-gray-400 mt-1">Semua transaksi</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-medium text-gray-500">Campaign Didukung</span>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-green-100">
                    <i class="fa-solid fa-heart text-green-600 text-sm"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-gray-800">{{ $campaignDidukung }}</div>
            <div class="text-xs text-gray-400 mt-1">Program aktif</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Riwayat Donasi -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-bold text-gray-800">Riwayat Donasi</h2>
                    <span class="text-xs text-gray-400">{{ $donations->count() }} transaksi</span>
                </div>
                <div class="overflow-x-auto">
                    @if($donations->isEmpty())
                    <div class="py-16 text-center text-gray-400">
                        <i class="fa-solid fa-inbox text-4xl mb-3 opacity-40"></i>
                        <p>Belum ada riwayat donasi.</p>
                        <a href="{{ route('home') }}" class="mt-3 inline-block text-sm text-blue-700 underline">Donasi sekarang</a>
                    </div>
                    @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                            <tr>
                                <th class="px-5 py-3 text-left">Tanggal</th>
                                <th class="px-5 py-3 text-left">Campaign</th>
                                <th class="px-5 py-3 text-left">Jumlah</th>
                                <th class="px-5 py-3 text-left">Metode</th>
                                <th class="px-5 py-3 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($donations as $d)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-5 py-3 text-gray-500 whitespace-nowrap">{{ $d->created_at->format('d/m/Y') }}</td>
                                <td class="px-5 py-3 font-medium text-gray-800 max-w-xs truncate">{{ $d->campaign->title ?? '-' }}</td>
                                <td class="px-5 py-3 font-bold text-gray-800">Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-gray-500">{{ $d->payment_method }}</td>
                                <td class="px-5 py-3">
                                    @if($d->status === 'success')
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Sukses</span>
                                    @elseif($d->status === 'pending')
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">Pending</span>
                                    @else
                                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Gagal</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>
        </div>

        <!-- Profile Card & Campaign Didukung -->
        <div class="space-y-5">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center">
                <div class="w-16 h-16 rounded-full mx-auto mb-3 flex items-center justify-center text-2xl font-bold text-white" style="background:linear-gradient(135deg,#1a56db,#7e3af2)">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <h3 class="font-bold text-gray-800">{{ auth()->user()->name }}</h3>
                <p class="text-sm text-gray-400">{{ auth()->user()->email }}</p>
                <p class="text-xs text-gray-400 mt-1">Bergabung sejak {{ auth()->user()->created_at->format('d M Y') }}</p>
                <a href="{{ route('profile.edit') }}" class="mt-4 inline-block w-full py-2 rounded-xl text-sm font-semibold border-2 border-blue-200 text-blue-700 hover:bg-blue-50 transition-all">Ubah Profil</a>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-bold text-gray-800 mb-4">Campaign yang Didukung</h3>
                @forelse($donations->where('status','success')->unique('campaign_id')->take(4) as $d)
                    @if($d->campaign)
                    <a href="{{ route('campaign.show', $d->campaign->slug) }}" class="flex items-center gap-3 mb-3 hover:bg-gray-50 rounded-xl p-2 transition-all">
                        <div class="w-10 h-10 rounded-lg overflow-hidden flex-shrink-0 bg-blue-100">
                            @if($d->campaign->image && str_starts_with($d->campaign->image,'http'))
                                <img src="{{ $d->campaign->image }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center" style="background:linear-gradient(135deg,#1a56db,#7e3af2)"><i class="fa-solid fa-heart text-white text-xs"></i></div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-gray-800 truncate">{{ $d->campaign->title }}</p>
                            <p class="text-xs text-gray-400">Rp {{ number_format($d->amount, 0, ',', '.') }}</p>
                        </div>
                    </a>
                    @endif
                @empty
                    <p class="text-sm text-gray-400 text-center py-4">Belum ada campaign yang didukung.</p>
                @endforelse
                <a href="{{ route('home') }}" class="block text-center text-xs text-blue-700 mt-2 hover:underline">Lihat Semua Campaign →</a>
            </div>
        </div>
    </div>
</div>
@endsection
