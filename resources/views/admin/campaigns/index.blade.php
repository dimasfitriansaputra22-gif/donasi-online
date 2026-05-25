@extends('layouts.admin')
@section('title', 'Kelola Campaign')
@section('page-title', 'Campaign Donasi')
@section('page-subtitle', 'Kelola semua campaign donasi aktif')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('admin.campaigns.create') }}" class="btn-primary">
        <i class="fa-solid fa-plus"></i> Buat Campaign
    </a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase border-b border-gray-100">
                <tr>
                    <th class="px-5 py-4 text-left">Judul</th>
                    <th class="px-5 py-4 text-left">Target</th>
                    <th class="px-5 py-4 text-left">Terkumpul</th>
                    <th class="px-5 py-4 text-left">Persentase</th>
                    <th class="px-5 py-4 text-left">Status</th>
                    <th class="px-5 py-4 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($campaigns as $c)
                @php $pct = $c->target_amount > 0 ? min(100, round(($c->current_amount / $c->target_amount)*100)) : 0; @endphp
                <tr class="table-row">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl overflow-hidden flex-shrink-0">
                                @if($c->image && !str_starts_with($c->image,'http'))
                                    <img src="{{ asset('storage/' . $c->image) }}" class="w-full h-full object-cover">
                                @elseif($c->image)
                                    <img src="{{ $c->image }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center" style="background:linear-gradient(135deg,#1a56db,#7e3af2)"><i class="fa-solid fa-heart text-white text-xs"></i></div>
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 max-w-xs truncate">{{ Str::limit($c->title, 40) }}</p>
                                <p class="text-xs text-gray-400">{{ $c->donations_count }} donatur</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 font-medium text-gray-700">Rp {{ number_format($c->target_amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-4 font-bold text-blue-700">Rp {{ number_format($c->current_amount, 0, ',', '.') }}</td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <div class="progress-bar flex-1 h-2" style="min-width:60px">
                                <div class="progress-fill h-2" style="width:{{ $pct }}%"></div>
                            </div>
                            <span class="text-xs font-bold text-gray-600">{{ $pct }}%</span>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        @if($c->status === 'active')
                            <span class="badge badge-success">Aktif</span>
                        @elseif($c->status === 'finished')
                            <span class="badge badge-info">Selesai</span>
                        @else
                            <span class="badge badge-danger">Ditutup</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.campaigns.show', $c) }}" class="btn-info text-white" style="padding:5px 10px;border-radius:8px;font-size:12px;text-decoration:none">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.campaigns.edit', $c) }}" class="btn-warning text-white" style="padding:5px 10px;border-radius:8px;font-size:12px;text-decoration:none">
                                <i class="fa-solid fa-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.campaigns.destroy', $c) }}" onsubmit="return confirm('Hapus campaign ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger" style="padding:5px 10px;border-radius:8px;font-size:12px">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-16 text-gray-400">
                    <i class="fa-solid fa-inbox text-3xl mb-2 block opacity-40"></i>
                    Belum ada campaign.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
