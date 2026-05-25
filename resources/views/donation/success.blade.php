@extends('layouts.app')
@section('title', 'Donasi Berhasil')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <!-- Breadcrumbs -->
    <div class="mb-6 text-sm text-gray-500 text-center md:text-left">
        <a href="{{ route('home') }}" class="hover:text-blue-700">Beranda</a> &rsaquo;
        <a href="{{ route('campaign.show', $donation->campaign->slug) }}" class="hover:text-blue-700">Campaign</a> &rsaquo;
        <span class="text-gray-800 font-medium">Selesai</span>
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
                <div class="w-8 h-8 rounded-full gradient-primary flex items-center justify-center text-white text-sm font-semibold">
                    <i class="fa-solid fa-check"></i>
                </div>
                <span class="text-xs font-semibold text-blue-700 mt-2">Konfirmasi</span>
            </div>

            <div class="h-1 flex-1 bg-blue-600 mx-2 -mt-6"></div>

            <!-- Step 3 -->
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 rounded-full gradient-primary flex items-center justify-center text-white text-sm font-semibold">
                    <i class="fa-solid fa-check"></i>
                </div>
                <span class="text-xs font-semibold text-blue-700 mt-2">Pembayaran</span>
            </div>

            <div class="h-1 flex-1 bg-blue-600 mx-2 -mt-6"></div>

            <!-- Step 4 -->
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 rounded-full text-white flex items-center justify-center text-sm font-semibold" style="background-color: #7e3af2; box-shadow: 0 0 0 4px rgba(126, 58, 242, 0.15);">
                    <i class="fa-solid fa-check text-xs"></i>
                </div>
                <span class="text-xs font-semibold text-purple-700 mt-2">Selesai</span>
            </div>
        </div>
    </div>

    <!-- Success Message and Receipt Card -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full text-green-600 mb-6 shadow-sm ring-8 ring-green-50">
            <i class="fa-solid fa-check text-4xl"></i>
        </div>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-800 mb-3">Donasi Berhasil! 🎉</h2>
        <p class="text-sm md:text-base text-gray-600 max-w-lg mx-auto leading-relaxed">
            Terima kasih, <strong>{{ $donation->user->name }}</strong>. Donasi Anda telah kami terima dan akan segera disalurkan untuk program <strong>{{ $donation->campaign->title }}</strong>.
        </p>
    </div>

    <!-- Bukti Donasi Box -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mb-6">
        <h3 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-4 mb-4">Bukti Donasi</h3>
        
        <div class="space-y-4">
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500 font-medium">ID Donasi</span>
                <span class="text-gray-800 font-mono font-bold">#DON-{{ $donation->id }}</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500 font-medium">Campaign</span>
                <span class="text-gray-800 font-semibold text-right max-w-xs md:max-w-md">{{ $donation->campaign->title }}</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500 font-medium">Nominal</span>
                <span class="text-blue-700 font-extrabold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500 font-medium">Metode</span>
                <span class="text-gray-800 font-semibold">{{ $donation->payment_method }}</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500 font-medium">Tanggal</span>
                <span class="text-gray-800 font-semibold">{{ $donation->updated_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</span>
            </div>
        </div>
    </div>

    <!-- Buttons -->
    <div class="space-y-3">
        <!-- Share and Download Buttons -->
        <div class="grid grid-cols-2 gap-3">
            <button onclick="shareDonation()" class="py-3 rounded-xl border border-gray-200 text-gray-700 font-bold text-sm bg-white hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
                <i class="fa-solid fa-share-nodes text-xs text-blue-600"></i> Bagikan
            </button>
            <button onclick="window.print()" class="py-3 rounded-xl border border-gray-200 text-gray-700 font-bold text-sm bg-white hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
                <i class="fa-solid fa-download text-xs text-blue-600"></i> Unduh Bukti
            </button>
        </div>

        <!-- Main actions -->
        <a href="{{ route('campaign.show', $donation->campaign->slug) }}" class="block w-full text-center py-3.5 rounded-xl text-white font-bold text-sm btn-primary flex items-center justify-center gap-2 shadow-md">
            <i class="fa-solid fa-heart text-xs"></i> Donasi Lagi
        </a>
        <a href="{{ route('home') }}" class="block w-full text-center py-3 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold text-sm transition-colors">
            &larr; Kembali ke Beranda
        </a>
    </div>
</div>

@push('scripts')
<script>
    function shareDonation() {
        if (navigator.share) {
            navigator.share({
                title: 'Saya baru saja berdonasi!',
                text: 'Mari ikut berbagi kebaikan untuk program: {{ $donation->campaign->title }} melalui Sistem Donasi Online.',
                url: window.location.href,
            }).then(() => {
                console.log('Thanks for sharing!');
            }).catch((err) => {
                console.error('Sharing failed', err);
            });
        } else {
            // Fallback for browsers that don't support Web Share API
            const shareUrl = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('Mari ikut berbagi kebaikan untuk program: {{ $donation->campaign->title }} melalui Sistem Donasi Online.');
            const whatsappUrl = `https://api.whatsapp.com/send?text=${text}%20${shareUrl}`;
            window.open(whatsappUrl, '_blank');
        }
    }
</script>
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .bg-white.rounded-2xl {
            border: none;
            box-shadow: none;
        }
        .max-w-3xl, .max-w-3xl * {
            visibility: visible;
        }
        .max-w-3xl {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        /* Hide buttons and steppers and header/footer on print */
        nav, footer, .mb-6, .mb-10, .grid, .btn-primary, .border-gray-200 {
            display: none !important;
        }
    }
</style>
@endpush
@endsection
