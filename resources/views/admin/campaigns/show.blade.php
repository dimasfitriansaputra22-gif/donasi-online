@extends('layouts.admin')
@section('title', $campaign->title)
@section('page-title', 'Detail Campaign')
@section('page-subtitle', $campaign->title)

@section('content')
<div class="flex items-center justify-between mb-6">
    <a href="{{ route('admin.campaigns.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-blue-700">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
    <div class="flex gap-2">
        <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="btn-warning text-white" style="text-decoration:none">
            <i class="fa-solid fa-pencil"></i> Edit
        </a>
        <form method="POST" action="{{ route('admin.campaigns.destroy', $campaign) }}" onsubmit="return confirm('Yakin hapus campaign ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i> Hapus</button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-5">
        <!-- Campaign Info -->
        <div class="card p-5">
            @if($campaign->image)
                @if(str_starts_with($campaign->image,'http'))
                    <img src="{{ $campaign->image }}" class="w-full rounded-xl mb-4" style="height:220px;object-fit:cover">
                @else
                    <img src="{{ asset('storage/'.$campaign->image) }}" class="w-full rounded-xl mb-4" style="height:220px;object-fit:cover">
                @endif
            @endif
            <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $campaign->title }}</h2>
            @php $pct = $campaign->target_amount > 0 ? min(100, round(($campaign->current_amount / $campaign->target_amount)*100)) : 0; @endphp
            <div class="mb-4">
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-500">Progress <strong class="text-blue-700">{{ $pct }}%</strong></span>
                    <span class="font-bold">Rp {{ number_format($campaign->current_amount, 0, ',', '.') }} / Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</span>
                </div>
                <div class="progress-bar h-3">
                    <div class="progress-fill h-3" style="width:{{ $pct }}%"></div>
                </div>
            </div>
            <p class="text-sm text-gray-600 leading-relaxed">{{ $campaign->description }}</p>
        </div>

        <!-- Donations Table -->
        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">Rincian Donasi ({{ $donations->count() }})</h3>
            </div>
            <div class="overflow-x-auto w-full">
                <table class="w-full text-sm min-w-[600px]">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left">Tanggal</th>
                            <th class="px-5 py-3 text-left">Donatur</th>
                            <th class="px-5 py-3 text-left">Jumlah</th>
                            <th class="px-5 py-3 text-left">Metode</th>
                            <th class="px-5 py-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($donations as $d)
                        <tr class="table-row">
                            <td class="px-5 py-3 text-gray-500 text-xs whitespace-nowrap">{{ $d->created_at->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 font-medium text-gray-800 whitespace-nowrap">{{ $d->user->name ?? '-' }}</td>
                            <td class="px-5 py-3 font-bold text-gray-800 whitespace-nowrap">Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-gray-500 whitespace-nowrap">{{ $d->payment_method }}</td>
                            <td class="px-5 py-3 whitespace-nowrap">
                                @if($d->status === 'success') <span class="badge badge-success">Sukses</span>
                                @elseif($d->status === 'pending') <span class="badge badge-warning">Pending</span>
                                @else <span class="badge badge-danger">Gagal</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-8 text-gray-400">Belum ada donasi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Stats Sidebar -->
    <div class="space-y-4">
        <div class="card p-5 space-y-4">
            <h3 class="font-bold text-gray-800">Statistik Campaign</h3>
            @foreach([['fa-users','Total Donatur',$donations->count().' orang','blue'],['fa-check-circle','Donasi Sukses',$donations->where('status','success')->count().' transaksi','green'],['fa-calendar','Batas Waktu',$campaign->end_date->format('d M Y'),'orange'],['fa-tag','Status',ucfirst($campaign->status),'purple']] as [$icon,$label,$val,$color])
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-{{ $color }}-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-{{ $icon }} text-{{ $color }}-600 text-sm"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400">{{ $label }}</p>
                    <p class="font-semibold text-gray-800 text-sm">{{ $val }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
