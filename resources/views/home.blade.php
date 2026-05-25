@extends('layouts.app')
@section('title', 'Beranda - Sistem Donasi Online')

@section('content')
<div style="max-width:1200px; margin: 32px auto; padding: 0 16px;">
    <section style="background:linear-gradient(135deg,#1a56db 0%,#7e3af2 100%);padding:80px 16px;position:relative;overflow:hidden;border-radius:24px">
        <div style="position:absolute;inset:0;opacity:.08">
            <div style="position:absolute;top:40px;left:40px;width:280px;height:280px;background:white;border-radius:50%;filter:blur(60px)"></div>
            <div style="position:absolute;bottom:40px;right:40px;width:360px;height:360px;background:white;border-radius:50%;filter:blur(60px)"></div>
        </div>
        <div style="max-width:900px;margin:0 auto;text-align:center;position:relative;z-index:1">
            <span style="display:inline-block;background:rgba(255,255,255,.2);color:white;font-size:13px;font-weight:600;padding:6px 18px;border-radius:999px;margin-bottom:20px">🤝 Platform Donasi Terpercaya & Transparan</span>
            <h1 style="font-size:clamp(28px,5vw,52px);font-weight:800;color:white;line-height:1.2;margin:0 0 16px">Bersama Kita Bisa<br>Membuat Perubahan</h1>
            <p style="color:rgba(255,255,255,.85);font-size:17px;margin:0 0 32px;max-width:600px;margin-left:auto;margin-right:auto">Donasi Anda sangat berarti bagi mereka yang membutuhkan. Mulai berdonasi sekarang dan jadilah bagian dari perubahan positif.</p>
            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
                <a href="#campaigns" style="background:white;color:#1a56db;font-weight:700;padding:14px 32px;border-radius:14px;text-decoration:none;font-size:15px;transition:all .2s;box-shadow:0 4px 20px rgba(0,0,0,.15)">Donasi Sekarang →</a>
                @guest
                <a href="{{ route('register') }}" style="border:2px solid rgba(255,255,255,.7);color:white;font-weight:700;padding:14px 32px;border-radius:14px;text-decoration:none;font-size:15px">Bergabung Gratis</a>
                @endguest
            </div>
        </div>
    </section>
</div>

<!-- Stats -->
<section style="background:white;border-bottom:1px solid #f1f5f9">
    <div style="max-width:1200px;margin:0 auto;padding:32px 16px;display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:24px;text-align:center">
        @php
            function formatRupiah($angka) {
                if ($angka >= 1000000000) {
                    return 'Rp ' . round($angka / 1000000000, 1) . ' M+';
                } elseif ($angka >= 1000000) {
                    return 'Rp ' . round($angka / 1000000, 1) . ' Jt+';
                }
                return 'Rp ' . number_format($angka, 0, ',', '.');
            }
        @endphp
        @foreach([[formatRupiah($totalDonasi),'Total Donasi Terkumpul','#1a56db'],[$campaignAktif.' Campaign','Program Aktif','#7e3af2'],[number_format($totalDonatur, 0, ',', '.'),'Total Donatur','#10b981'],[$danaTersalurkan,'Dana Tersalurkan','#f59e0b']] as [$val,$label,$color])
        <div>
            <div style="font-size:26px;font-weight:800;color:{{ $color }}">{{ $val }}</div>
            <div style="font-size:13px;color:#94a3b8;margin-top:4px">{{ $label }}</div>
        </div>
        @endforeach
    </div>
</section>

<!-- Campaigns -->
<section id="campaigns" style="max-width:1200px;margin:0 auto;padding:60px 16px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:32px">
        <div>
            <h2 style="font-size:24px;font-weight:800;color:#1e293b;margin:0">Campaign Terbaru</h2>
            <p style="font-size:14px;color:#94a3b8;margin:4px 0 0">Pilih campaign yang ingin Anda dukung</p>
        </div>
    </div>

    @if($campaigns->isEmpty())
    <div style="text-align:center;padding:80px 0;color:#94a3b8">
        <i class="fa-solid fa-heart-crack" style="font-size:48px;opacity:.4;display:block;margin-bottom:12px"></i>
        <p>Belum ada campaign aktif saat ini.</p>
    </div>
    @else
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px">
        @foreach($campaigns as $campaign)
        @php
            $pct = $campaign->target_amount > 0 ? min(100, round(($campaign->current_amount / $campaign->target_amount)*100)) : 0;
            $daysLeft = now()->diffInDays($campaign->end_date, false);
        @endphp
        <div style="background:white;border-radius:20px;border:1px solid #f1f5f9;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.04);transition:transform .3s,box-shadow .3s;display:flex;flex-direction:column" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 20px 40px rgba(26,86,219,.15)'" onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px rgba(0,0,0,.04)'">
            <div style="position:relative;height:180px;overflow:hidden;flex-shrink:0">
                @if($campaign->image && !str_starts_with($campaign->image,'http'))
                    <img src="{{ asset('storage/'.$campaign->image) }}" alt="{{ $campaign->title }}" style="width:100%;height:100%;object-fit:cover">
                @elseif($campaign->image)
                    <img src="{{ $campaign->image }}" alt="{{ $campaign->title }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    <div style="width:100%;height:100%;background:linear-gradient(135deg,#1a56db,#7e3af2);display:flex;align-items:center;justify-content:center">
                        <i class="fa-solid fa-heart" style="color:white;font-size:50px;opacity:.4"></i>
                    </div>
                @endif
                <div style="position:absolute;top:0;left:0">
                    <div style="background:#10558d;color:white;font-size:12px;font-weight:700;padding:8px 18px;border-bottom-right-radius:16px;border-top-left-radius:20px;line-height:1">
                        @if($daysLeft > 0) {{ (int)ceil($daysLeft) }} hari lagi @else Berakhir @endif
                    </div>
                </div>
            </div>
            <div style="padding:16px;display:flex;flex-direction:column;flex:1">
                <h3 style="font-weight:700;color:#1e293b;font-size:14px;line-height:1.4;margin:0 0 12px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ $campaign->title }}</h3>
                <div style="margin-bottom:12px">
                    <div style="display:flex;justify-content:space-between;font-size:12px;color:#94a3b8;margin-bottom:5px">
                        <span>Terkumpul</span>
                        <span style="font-weight:700;color:#1a56db">{{ $pct }}%</span>
                    </div>
                    <div style="background:#f1f5f9;border-radius:999px;height:8px;overflow:hidden">
                        <div style="height:8px;border-radius:999px;background:linear-gradient(135deg,#1a56db,#7e3af2);width:{{ $pct }}%;transition:width 1s ease"></div>
                    </div>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:14px">
                    <div>
                        <div style="font-size:11px;color:#94a3b8">Terkumpul</div>
                        <div style="font-size:13px;font-weight:700;color:#1e293b">Rp {{ number_format($campaign->current_amount, 0, ',', '.') }}</div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-size:11px;color:#94a3b8">Target</div>
                        <div style="font-size:13px;font-weight:700;color:#1e293b">Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</div>
                    </div>
                </div>
                <a href="{{ route('campaign.show', $campaign->slug) }}" style="display:block;width:100%;text-align:center;padding:10px;border-radius:12px;background:linear-gradient(135deg,#1a56db,#7e3af2);color:white;font-weight:700;font-size:13px;text-decoration:none;transition:box-shadow .2s;margin-top:auto;box-sizing:border-box" onmouseover="this.style.boxShadow='0 6px 20px rgba(26,86,219,.4)'" onmouseout="this.style.boxShadow=''">
                    Donasi Sekarang
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</section>

<!-- How it Works -->
<section style="background:linear-gradient(135deg,#f0f7ff,#f5f0ff);padding:64px 16px">
    <div style="max-width:900px;margin:0 auto;text-align:center">
        <h2 style="font-size:24px;font-weight:800;color:#1e293b;margin:0 0 8px">Cara Berdonasi</h2>
        <p style="color:#94a3b8;margin:0 0 48px">Mudah, cepat, dan transparan hanya dalam 3 langkah</p>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:24px">

            <!-- Step 1 -->
            <div style="background:white;border-radius:20px;padding:32px 24px;box-shadow:0 4px 16px rgba(26,86,219,0.08);border:1px solid #e8f0fe">
                <div style="width:64px;height:64px;background:linear-gradient(135deg,#dbeafe,#bfdbfe);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 4px 12px rgba(26,86,219,0.15)">
                    <i class="fa-solid fa-magnifying-glass" style="color:#1a56db;font-size:26px"></i>
                </div>
                <div style="width:28px;height:28px;background:linear-gradient(135deg,#1a56db,#3b82f6);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px">
                    <span style="color:white;font-size:12px;font-weight:700">1</span>
                </div>
                <h3 style="font-weight:700;color:#1e293b;margin:0 0 8px;font-size:16px">Pilih Campaign</h3>
                <p style="color:#64748b;font-size:13px;line-height:1.6;margin:0">Temukan campaign yang membutuhkan bantuan Anda.</p>
            </div>

            <!-- Step 2 -->
            <div style="background:white;border-radius:20px;padding:32px 24px;box-shadow:0 4px 16px rgba(126,58,242,0.08);border:1px solid #ede9fe">
                <div style="width:64px;height:64px;background:linear-gradient(135deg,#ede9fe,#ddd6fe);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 4px 12px rgba(126,58,242,0.15)">
                    <i class="fa-solid fa-money-bill-wave" style="color:#7e3af2;font-size:26px"></i>
                </div>
                <div style="width:28px;height:28px;background:linear-gradient(135deg,#7e3af2,#a78bfa);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px">
                    <span style="color:white;font-size:12px;font-weight:700">2</span>
                </div>
                <h3 style="font-weight:700;color:#1e293b;margin:0 0 8px;font-size:16px">Isi Nominal</h3>
                <p style="color:#64748b;font-size:13px;line-height:1.6;margin:0">Tentukan jumlah donasi dan pilih metode pembayaran.</p>
            </div>

            <!-- Step 3 -->
            <div style="background:white;border-radius:20px;padding:32px 24px;box-shadow:0 4px 16px rgba(16,185,129,0.08);border:1px solid #d1fae5">
                <div style="width:64px;height:64px;background:linear-gradient(135deg,#d1fae5,#a7f3d0);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 4px 12px rgba(16,185,129,0.15)">
                    <i class="fa-solid fa-heart" style="color:#10b981;font-size:26px"></i>
                </div>
                <div style="width:28px;height:28px;background:linear-gradient(135deg,#10b981,#34d399);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px">
                    <span style="color:white;font-size:12px;font-weight:700">3</span>
                </div>
                <h3 style="font-weight:700;color:#1e293b;margin:0 0 8px;font-size:16px">Donasi Berhasil</h3>
                <p style="color:#64748b;font-size:13px;line-height:1.6;margin:0">Donasi Anda langsung tersalurkan kepada yang membutuhkan.</p>
            </div>

        </div>
    </div>
</section>
@endsection
