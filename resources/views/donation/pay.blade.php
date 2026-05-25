@extends('layouts.app')
@section('title', 'Pembayaran Donasi')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <!-- Breadcrumbs -->
    <div class="mb-6 text-sm text-gray-500 text-center md:text-left">
        <a href="{{ route('home') }}" class="hover:text-blue-700">Beranda</a> &rsaquo;
        <a href="{{ route('campaign.show', $donation->campaign->slug) }}" class="hover:text-blue-700">Campaign</a> &rsaquo;
        <span class="text-gray-800 font-medium">Pembayaran</span>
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
                <div class="w-8 h-8 rounded-full text-white flex items-center justify-center text-sm font-semibold" style="background-color: #7e3af2; box-shadow: 0 0 0 4px rgba(126, 58, 242, 0.15);">
                    3
                </div>
                <span class="text-xs font-semibold text-purple-700 mt-2">Pembayaran</span>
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

    <!-- Countdown Timer -->
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 mb-6 flex items-center justify-center gap-2 text-amber-800">
        <i class="fa-regular fa-clock text-lg animate-pulse"></i>
        <span class="text-sm font-medium">Selesaikan pembayaran dalam</span>
        <span id="countdown" class="text-base font-bold text-amber-900 bg-amber-100 px-2 py-0.5 rounded-lg">15:00</span>
        <span class="text-sm font-medium">menit</span>
    </div>

    <!-- Instruction Box -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mb-6">
        @if($donation->payment_method === 'QRIS')
            <div class="text-center mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Scan QR Code berikut</h3>
                
                <!-- SVG QR Code Mockup -->
                <div class="inline-block p-4 border border-gray-100 rounded-2xl bg-white shadow-inner mb-4">
                    <svg width="200" height="200" viewBox="0 0 100 100" class="mx-auto text-blue-900">
                        <!-- Background -->
                        <rect width="100" height="100" fill="white" />
                        <!-- QR Pattern Blocks (Mockup) -->
                        <rect x="5" y="5" width="25" height="25" fill="#1a56db" />
                        <rect x="10" y="10" width="15" height="15" fill="white" />
                        <rect x="13" y="13" width="9" height="9" fill="#7e3af2" />
                        
                        <rect x="70" y="5" width="25" height="25" fill="#1a56db" />
                        <rect x="75" y="10" width="15" height="15" fill="white" />
                        <rect x="78" y="13" width="9" height="9" fill="#7e3af2" />
                        
                        <rect x="5" y="70" width="25" height="25" fill="#1a56db" />
                        <rect x="10" y="75" width="15" height="15" fill="white" />
                        <rect x="13" y="78" width="9" height="9" fill="#7e3af2" />

                        <rect x="70" y="70" width="10" height="10" fill="#1a56db" />
                        <rect x="85" y="85" width="10" height="10" fill="#7e3af2" />
                        <rect x="80" y="75" width="5" height="5" fill="#1a56db" />
                        <rect x="75" y="80" width="5" height="5" fill="#7e3af2" />

                        <!-- Simulated middle pixels -->
                        <rect x="35" y="5" width="5" height="15" fill="#1a56db" />
                        <rect x="45" y="15" width="15" height="5" fill="#7e3af2" />
                        <rect x="35" y="25" width="10" height="10" fill="#1a56db" />
                        <rect x="50" y="35" width="15" height="15" fill="#7e3af2" />
                        <rect x="5" y="40" width="10" height="5" fill="#1a56db" />
                        <rect x="20" y="45" width="15" height="10" fill="#7e3af2" />
                        <rect x="40" y="55" width="25" height="5" fill="#1a56db" />
                        <rect x="70" y="35" width="5" height="15" fill="#7e3af2" />
                        <rect x="85" y="20" width="10" height="10" fill="#1a56db" />
                        
                        <rect x="35" y="75" width="15" height="10" fill="#7e3af2" />
                        <rect x="55" y="70" width="10" height="5" fill="#1a56db" />
                        <rect x="60" y="80" width="5" height="15" fill="#7e3af2" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500 max-w-sm mx-auto">Scan menggunakan aplikasi mobile banking atau dompet digital Anda (Gopay, OVO, Dana, LinkAja, BCA Mobile, dll)</p>
            </div>
        @elseif($donation->payment_method === 'Transfer Bank')
            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-800 text-center mb-4">Transfer ke Rekening Bank</h3>
                
                <div class="bg-gray-50 border border-gray-100 rounded-xl p-5 mb-4">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-semibold text-gray-600">Nama Bank</span>
                        <span class="text-sm font-bold text-gray-800">Bank Mandiri</span>
                    </div>
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-semibold text-gray-600">Nomor Rekening</span>
                        <div class="flex items-center gap-2">
                            <span id="norek" class="text-sm font-bold text-gray-800">123-456-7890</span>
                            <button onclick="copyToClipboard('norek')" class="text-xs text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1">
                                <i class="fa-regular fa-copy"></i> Salin
                            </button>
                        </div>
                    </div>
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-semibold text-gray-600">Atas Nama</span>
                        <span class="text-sm font-bold text-gray-800">Yayasan Donasi Online</span>
                    </div>
                    <hr class="border-gray-200/60 my-3">
                    <div class="flex justify-between items-start">
                        <span class="text-sm font-semibold text-gray-600">Rincian Nominal</span>
                        <div class="text-right">
                            <div class="text-xs text-gray-500">Nominal Donasi: Rp {{ number_format($donation->amount, 0, ',', '.') }}</div>
                            <div class="text-xs text-purple-600 font-medium">Kode Unik: Rp {{ $donation->unique_code }}</div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center mt-3 pt-3 border-t border-dashed border-gray-200">
                        <span class="text-sm font-semibold text-gray-800">Total Transfer</span>
                        <div class="flex items-center gap-2">
                            <span id="total-transfer" class="text-base font-bold text-blue-700">Rp {{ number_format($donation->amount + $donation->unique_code, 0, ',', '.') }}</span>
                            <button onclick="copyToClipboardRaw('{{ $donation->amount + $donation->unique_code }}')" class="text-xs text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1">
                                <i class="fa-regular fa-copy"></i> Salin
                            </button>
                        </div>
                    </div>
                </div>
                <div class="bg-purple-50 border border-purple-100 rounded-xl p-4 text-xs text-purple-800 flex items-start gap-2.5">
                    <i class="fa-solid fa-triangle-exclamation text-base text-purple-600 mt-0.5"></i>
                    <p class="leading-relaxed">
                        <strong>PENTING:</strong> Pastikan Anda mentransfer nominal yang <strong>persis sama hingga 3 digit terakhir</strong>. Kode unik membantu kami mendeteksi donasi Anda secara otomatis secara cepat.
                    </p>
                </div>
            </div>
        @else
            <!-- Fallback payment instructions (E-Wallet / Credit Card) -->
            <div class="text-center mb-6 py-6">
                <i class="fa-solid fa-credit-card text-4xl text-blue-600 mb-3"></i>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Petunjuk Pembayaran</h3>
                <p class="text-sm text-gray-500 max-w-md mx-auto mb-4">Silakan ikuti instruksi yang dikirimkan ke aplikasi dompet digital Anda atau lengkapi proses otentikasi kartu kredit Anda.</p>
                <div class="bg-gray-50 rounded-xl p-4 inline-block text-xs font-semibold text-gray-700 border border-gray-100">
                    Sistem akan menyegarkan status pembayaran setelah terdeteksi.
                </div>
            </div>
        @endif

        <!-- Donation summary details -->
        <div class="border-t border-gray-100 pt-6">
            <div class="space-y-3.5">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500 font-medium">Campaign</span>
                    <span class="text-gray-800 font-semibold text-right max-w-xs md:max-w-md">{{ $donation->campaign->title }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500 font-medium">Nominal Donasi</span>
                    <span class="text-gray-800 font-bold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500 font-medium">ID Transaksi</span>
                    <span class="text-gray-800 font-mono font-bold">#TRX-{{ $donation->id }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500 font-medium">Status</span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                        Menunggu Pembayaran
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Check Status Button -->
    <div class="space-y-4">
        <form action="{{ route('donation.pay.check', $donation->id) }}" method="POST">
            @csrf
            <button type="submit" class="w-full py-3.5 rounded-xl text-blue-700 font-bold text-sm bg-blue-50 border-2 border-blue-200 hover:bg-blue-100 hover:border-blue-300 transition-colors flex items-center justify-center gap-2 shadow-sm">
                <i class="fa-solid fa-arrows-rotate text-xs animate-spin-slow"></i> Cek Status Pembayaran
            </button>
        </form>

        <p class="text-center text-xs text-gray-400 flex items-center justify-center gap-1.5 pt-2">
            <i class="fa-solid fa-lock text-xs"></i> Transaksi aman & terenkripsi
        </p>
    </div>
</div>

@push('scripts')
<script>
    // Countdown Timer (15 minutes)
    const countdownEl = document.getElementById('countdown');
    let timeLeft = 15 * 60; // 15 minutes in seconds

    const timer = setInterval(() => {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;

        countdownEl.innerText = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

        if (timeLeft <= 0) {
            clearInterval(timer);
            countdownEl.innerText = "Expired";
            countdownEl.classList.remove('bg-amber-100', 'text-amber-900');
            countdownEl.classList.add('bg-red-100', 'text-red-900');
        } else {
            timeLeft--;
        }
    }, 1000);

    // Copy to clipboard helpers
    function copyToClipboard(elementId) {
        const text = document.getElementById(elementId).innerText;
        navigator.clipboard.writeText(text).then(() => {
            alert('Nomor rekening berhasil disalin!');
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    }

    function copyToClipboardRaw(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Nominal transfer berhasil disalin!');
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    }
</script>
<style>
    @keyframes spin-slow {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .animate-spin-slow {
        animation: spin-slow 3s linear infinite;
    }
</style>
@endpush
@endsection
