@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Kelola donasi dengan mudah dan transparan')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-500">Total Donasi</span>
            <div class="stat-icon" style="background:linear-gradient(135deg,#1a56db,#7e3af2)">
                <i class="fa-solid fa-money-bill-wave text-white text-lg"></i>
            </div>
        </div>
        <div class="text-2xl font-extrabold text-gray-800">Rp {{ number_format($totalDonasi, 0, ',', '.') }}</div>
        <div class="text-xs text-green-600 mt-1 font-semibold">+6.3% dari bulan lalu</div>
    </div>
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-500">Total Donatur</span>
            <div class="stat-icon bg-purple-100">
                <i class="fa-solid fa-users text-purple-600 text-lg"></i>
            </div>
        </div>
        <div class="text-2xl font-extrabold text-gray-800">{{ $totalDonatur }}</div>
        <div class="text-xs text-green-600 mt-1 font-semibold">+4.8% dari bulan lalu</div>
    </div>
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-500">Total Campaign</span>
            <div class="stat-icon bg-blue-100">
                <i class="fa-solid fa-bullhorn text-blue-600 text-lg"></i>
            </div>
        </div>
        <div class="text-2xl font-extrabold text-gray-800">{{ $totalCampaign }}</div>
        <div class="text-xs text-green-600 mt-1 font-semibold">+2 campaign baru</div>
    </div>
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-500">Donasi Bulan Ini</span>
            <div class="stat-icon bg-green-100">
                <i class="fa-solid fa-chart-line text-green-600 text-lg"></i>
            </div>
        </div>
        <div class="text-2xl font-extrabold text-gray-800">Rp {{ number_format($donasiBulanIni, 0, ',', '.') }}</div>
        <div class="text-xs text-green-600 mt-1 font-semibold">+15.2% dari kemarin</div>
    </div>
</div>

<!-- Chart & Pie -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
    <div class="lg:col-span-2 card p-5">
        <h3 class="font-bold text-gray-800 mb-1">Grafik Donasi (6 Bulan Terakhir)</h3>
        <p class="text-xs text-gray-400 mb-4">Total nominal donasi per bulan</p>
        <canvas id="donationChart" height="100"></canvas>
    </div>
    <div class="card p-5">
        <h3 class="font-bold text-gray-800 mb-1">Persentase Metode Pembayaran</h3>
        <p class="text-xs text-gray-400 mb-4">Berdasarkan total transaksi</p>
        <canvas id="paymentChart" height="160"></canvas>
        <div class="mt-4 space-y-2">
            @foreach(['Transfer Bank' => '#1a56db', 'E-Wallet' => '#7e3af2', 'QRIS' => '#10b981', 'Kartu Kredit' => '#f59e0b'] as $method => $color)
            <div class="flex items-center gap-2 text-xs">
                <div class="w-3 h-3 rounded-full flex-shrink-0" style="background:{{ $color }}"></div>
                <span class="text-gray-600">{{ $method }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Tables -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Recent Donations -->
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-800">Donasi Terbaru</h3>
            <a href="{{ route('admin.campaigns.index') }}" class="text-xs text-blue-700 hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto w-full">
            <table class="w-full text-sm min-w-[500px]">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">Donatur</th>
                        <th class="px-5 py-3 text-left">Campaign</th>
                        <th class="px-5 py-3 text-left">Jumlah</th>
                        <th class="px-5 py-3 text-left">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($recentDonations as $d)
                    <tr class="table-row">
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $d->user->name ?? '-' }}</td>
                        <td class="px-5 py-3 text-gray-500 max-w-xs truncate text-xs">{{ Str::limit($d->campaign->title ?? '-', 25) }}</td>
                        <td class="px-5 py-3 font-bold text-gray-800 whitespace-nowrap">Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-gray-400 text-xs whitespace-nowrap">{{ $d->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Campaign Progress -->
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-800">Progress Campaign</h3>
            <a href="{{ route('admin.campaigns.index') }}" class="text-xs text-blue-700 hover:underline">Kelola</a>
        </div>
        <div class="p-5 space-y-4">
            @foreach($campaigns->take(5) as $c)
            @php $pct = $c->target_amount > 0 ? min(100, round(($c->current_amount / $c->target_amount)*100)) : 0; @endphp
            <div>
                <div class="flex justify-between text-xs mb-1">
                    <span class="font-medium text-gray-700 truncate max-w-xs">{{ Str::limit($c->title, 35) }}</span>
                    <span class="font-bold text-blue-700 ml-2">{{ $pct }}%</span>
                </div>
                <div class="progress-bar h-2">
                    <div class="progress-fill h-2" style="width:{{ $pct }}%"></div>
                </div>
                <div class="flex justify-between text-xs text-gray-400 mt-1">
                    <span>Rp {{ number_format($c->current_amount, 0, ',', '.') }}</span>
                    <span>{{ $c->donations_count }} donatur</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chartData = @json($chartData);
new Chart(document.getElementById('donationChart'), {
    type: 'line',
    data: {
        labels: chartData.map(d => d.month),
        datasets: [{
            label: 'Total Donasi (Rp)',
            data: chartData.map(d => d.amount),
            borderColor: '#1a56db',
            backgroundColor: 'rgba(26,86,219,0.08)',
            borderWidth: 2.5,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#1a56db',
            pointRadius: 4,
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp '+new Intl.NumberFormat('id').format(v) } } } }
});
new Chart(document.getElementById('paymentChart'), {
    type: 'doughnut',
    data: {
        labels: ['Transfer Bank', 'E-Wallet', 'QRIS', 'Kartu Kredit'],
        datasets: [{ data: [40, 28, 22, 10], backgroundColor: ['#1a56db','#7e3af2','#10b981','#f59e0b'], borderWidth: 0 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, cutout: '70%' }
});
</script>
@endpush
