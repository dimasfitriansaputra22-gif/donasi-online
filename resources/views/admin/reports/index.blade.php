@extends('layouts.admin')
@section('title', 'Laporan Donasi')
@section('page-title', 'Laporan Donasi')
@section('page-subtitle', 'Cetak dan unduh laporan donasi')

@section('content')
<!-- Filter Period Card -->
<div class="card p-5 mb-6">
    <form method="GET" action="{{ route('admin.reports.index') }}" id="reportForm">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Pilih Periode</h3>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative">
                    <input type="date" name="start_date" value="{{ $startDate }}" 
                           class="form-input text-sm text-gray-700 py-2 px-3 border-2 border-gray-100 rounded-xl focus:border-blue-500 outline-none">
                </div>
                <span class="text-gray-400 text-sm">s/d</span>
                <div class="relative">
                    <input type="date" name="end_date" value="{{ $endDate }}" 
                           class="form-input text-sm text-gray-700 py-2 px-3 border-2 border-gray-100 rounded-xl focus:border-blue-500 outline-none">
                </div>
                <button type="submit" style="background: linear-gradient(135deg, #1a56db, #7e3af2);" class="px-5 py-2.5 text-white rounded-xl text-xs font-bold shadow-md hover:shadow-lg transition-all duration-200 inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-arrows-rotate"></i> Tampilkan
                </button>
            </div>
            <div>
                <a href="{{ route('admin.reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" style="background: linear-gradient(135deg, #059669, #10b981);" 
                   class="px-5 py-2.5 text-white rounded-xl text-xs font-bold shadow-md hover:shadow-lg transition-all duration-200 inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-file-excel"></i> Ekspor Excel
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Stats Cards (Mockup 4 style) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
    <!-- Total Donasi -->
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-500">Total Donasi</span>
            <div class="stat-icon" style="background:linear-gradient(135deg,#1a56db,#7e3af2)">
                <i class="fa-solid fa-wallet text-white text-base"></i>
            </div>
        </div>
        <div class="text-2xl font-extrabold text-gray-800">Rp {{ number_format($totalDonasi, 0, ',', '.') }}</div>
        <div class="text-xs text-gray-400 mt-1">Donasi berhasil dalam periode</div>
    </div>
    
    <!-- Total Donatur -->
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-500">Total Donatur</span>
            <div class="stat-icon bg-purple-100">
                <i class="fa-solid fa-users text-purple-600 text-base"></i>
            </div>
        </div>
        <div class="text-2xl font-extrabold text-gray-800">{{ number_format($totalDonatur, 0, ',', '.') }}</div>
        <div class="text-xs text-gray-400 mt-1">Donatur berpartisipasi</div>
    </div>
    
    <!-- Total Transaksi -->
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-500">Total Transaksi</span>
            <div class="stat-icon bg-emerald-100">
                <i class="fa-solid fa-receipt text-emerald-600 text-base"></i>
            </div>
        </div>
        <div class="text-2xl font-extrabold text-gray-800">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
        <div class="text-xs text-gray-400 mt-1">Transaksi sukses tercatat</div>
    </div>
</div>

<!-- Table Card (Mockup 4 style) -->
<div class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-bold text-gray-800">Rincian Laporan</h3>
        <span class="text-xs text-gray-400">Menampilkan {{ $donations->firstItem() ?? 0 }}-{{ $donations->lastItem() ?? 0 }} dari {{ $donations->total() }} data</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase border-b border-gray-100">
                <tr>
                    <th class="px-5 py-4 text-left">Tanggal</th>
                    <th class="px-5 py-4 text-left">Campaign</th>
                    <th class="px-5 py-4 text-left">Donatur</th>
                    <th class="px-5 py-4 text-left">Jumlah</th>
                    <th class="px-5 py-4 text-left">Metode</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($donations as $d)
                <tr class="table-row">
                    <td class="px-5 py-4 text-gray-500 whitespace-nowrap text-xs">
                        {{ $d->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-5 py-4 font-semibold text-gray-800 max-w-xs truncate">
                        {{ $d->campaign->title ?? '-' }}
                    </td>
                    <td class="px-5 py-4 text-gray-600">
                        {{ $d->user->name ?? '-' }}
                    </td>
                    <td class="px-5 py-4 font-bold text-slate-800">
                        Rp {{ number_format($d->amount, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                            @if(in_array($d->payment_method, ['Transfer Bank', 'Transfer Bank BCA', 'Transfer Bank Mandiri']))
                                <i class="fa-solid fa-building-columns text-blue-500"></i>
                            @elseif($d->payment_method === 'QRIS')
                                <i class="fa-solid fa-qrcode text-emerald-500"></i>
                            @elseif($d->payment_method === 'E-Wallet')
                                <i class="fa-solid fa-mobile-screen text-purple-500"></i>
                            @else
                                <i class="fa-solid fa-credit-card text-amber-500"></i>
                            @endif
                            {{ $d->payment_method }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-16 text-gray-400">
                        <i class="fa-solid fa-inbox text-3xl mb-2 block opacity-40"></i>
                        Tidak ada transaksi ditemukan untuk periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($donations->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-center">
        {{ $donations->links() }}
    </div>
    @endif
</div>
@endsection
