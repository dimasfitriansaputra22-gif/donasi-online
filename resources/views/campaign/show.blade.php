@extends('layouts.app')
@section('title', $campaign->title)

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('home') }}" class="hover:text-blue-700">Beranda</a> &rsaquo;
        <a href="{{ route('home') }}" class="hover:text-blue-700">Campaign</a> &rsaquo;
        <span class="text-gray-800 font-medium">{{ Str::limit($campaign->title, 40) }}</span>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Detail -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                @if($campaign->image && !str_starts_with($campaign->image, 'http'))
                    <img src="{{ asset('storage/'.$campaign->image) }}" alt="{{ $campaign->title }}" class="w-full" style="height:320px;object-fit:cover">
                @elseif($campaign->image)
                    <img src="{{ $campaign->image }}" alt="{{ $campaign->title }}" class="w-full" style="height:320px;object-fit:cover">
                @else
                    <div class="w-full flex items-center justify-center" style="height:320px;background:linear-gradient(135deg,#1a56db,#7e3af2)">
                        <i class="fa-solid fa-heart text-white opacity-40" style="font-size:80px"></i>
                    </div>
                @endif
                <div class="p-6">
                    @php
                        $pct = $campaign->target_amount > 0 ? min(100, round(($campaign->current_amount / $campaign->target_amount) * 100)) : 0;
                        $daysLeft = now()->diffInDays($campaign->end_date, false);
                    @endphp
                    <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $campaign->title }}</h1>
                    <div class="flex items-center gap-4 mb-6 flex-wrap">
                        <span class="flex items-center gap-1 text-sm text-gray-500"><i class="fa-regular fa-clock text-blue-600"></i> @if($daysLeft > 0) {{ (int)ceil($daysLeft) }} Hari Lagi @else Berakhir @endif</span>
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $campaign->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($campaign->status) }}</span>
                    </div>
                    <div class="mb-6">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-500">Terkumpul <strong class="text-blue-700">{{ $pct }}%</strong></span>
                            <span class="font-bold text-gray-800">Rp {{ number_format($campaign->current_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-3 rounded-full" style="width:{{ $pct }}%;background:linear-gradient(135deg,#1a56db,#7e3af2);transition:width 1s ease"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-400 mt-1">
                            <span>{{ $campaign->donations->count() }} Donatur</span>
                            <span>Target: Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="prose max-w-none text-gray-600 text-sm leading-relaxed">
                        {!! nl2br(e($campaign->description)) !!}
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Donation Form -->
        <div class="lg:col-span-1">
            @auth
                @if(auth()->user()->role === 'user' && $campaign->status === 'active')
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                    <h2 class="text-lg font-bold text-gray-800 mb-1">Isi Nominal Donasi</h2>
                    <p class="text-sm text-gray-500 mb-4">Pilih atau masukkan nominal donasi Anda</p>

                    @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-4">
                        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                    @endif

                    <form action="{{ route('donation.store', $campaign) }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-2 gap-2 mb-4">
                            @foreach([50000, 100000, 250000, 500000] as $amt)
                            <button type="button" onclick="setAmount({{ $amt }})"
                                class="amount-btn border-2 border-gray-200 rounded-xl py-2 text-sm font-semibold text-gray-700 hover:border-blue-600 hover:text-blue-700 hover:bg-blue-50 transition-all">
                                Rp {{ number_format($amt, 0, ',', '.') }}
                            </button>
                            @endforeach
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Nominal Lainnya</label>
                            <div class="flex items-center border-2 border-gray-200 rounded-xl overflow-hidden focus-within:border-blue-600">
                                <span class="px-3 text-gray-500 text-sm bg-gray-50 h-full flex items-center py-2.5">Rp</span>
                                <input type="number" name="amount" id="amount-input" min="10000" placeholder="Minimal 10.000"
                                    class="flex-1 px-3 py-2.5 text-sm outline-none" value="{{ old('amount') }}">
                            </div>
                        </div>
                        <div class="mb-6">
                            <label class="block text-xs font-semibold text-gray-600 mb-2">Pilih Metode Pembayaran</label>
                            <div class="space-y-2">
                                @foreach(['Transfer Bank' => 'fa-building-columns', 'QRIS' => 'fa-qrcode', 'E-Wallet' => 'fa-mobile-screen', 'Kartu Kredit' => 'fa-credit-card'] as $method => $icon)
                                <label class="flex items-center gap-3 border-2 border-gray-200 rounded-xl p-3 cursor-pointer hover:border-blue-500 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 transition-all">
                                    <input type="radio" name="payment_method" value="{{ $method }}" class="accent-blue-600" {{ old('payment_method') === $method ? 'checked' : ($method === 'Transfer Bank' ? 'checked' : '') }}>
                                    <i class="fa-solid fa-{{ $icon }} text-blue-600 w-4"></i>
                                    <span class="text-sm font-medium text-gray-700">{{ $method }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        <button type="submit" class="w-full py-3 rounded-xl text-white font-bold text-sm" style="background:linear-gradient(135deg,#1a56db,#7e3af2)">
                            <i class="fa-solid fa-heart mr-2"></i> Lanjutkan Pembayaran
                        </button>
                    </form>
                </div>
                @elseif(auth()->user()->role === 'admin')
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 text-center">
                    <i class="fa-solid fa-circle-info text-blue-600 text-2xl mb-2"></i>
                    <p class="text-sm text-blue-800 font-medium">Anda login sebagai Admin.</p>
                    <a href="{{ route('admin.campaigns.show', $campaign) }}" class="mt-3 inline-block text-sm text-blue-700 underline">Kelola Campaign Ini</a>
                </div>
                @else
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 text-center">
                    <p class="text-sm text-gray-600">Campaign ini sudah berakhir.</p>
                </div>
                @endif
            @else
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center sticky top-24">
                <i class="fa-solid fa-heart text-pink-500 text-3xl mb-3"></i>
                <h3 class="font-bold text-gray-800 mb-2">Ingin Berdonasi?</h3>
                <p class="text-sm text-gray-500 mb-4">Masuk atau daftar akun untuk mulai berdonasi.</p>
                <a href="{{ route('login') }}" class="block w-full text-center py-2.5 rounded-xl text-white font-bold text-sm mb-2" style="background:linear-gradient(135deg,#1a56db,#7e3af2)">Masuk</a>
                <a href="{{ route('register') }}" class="block w-full text-center py-2.5 rounded-xl text-blue-700 font-bold text-sm border-2 border-blue-200 hover:bg-blue-50 transition-all">Daftar Gratis</a>
            </div>
            @endauth
        </div>
    </div>
</div>

@push('scripts')
<script>
function setAmount(val) {
    document.getElementById('amount-input').value = val;
    document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('border-blue-600','text-blue-700','bg-blue-50'));
    event.target.classList.add('border-blue-600','text-blue-700','bg-blue-50');
}
</script>
@endpush
@endsection
