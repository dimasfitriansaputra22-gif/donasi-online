<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi Berhasil - Sistem Donasi Online</title>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }
        .header {
            background: linear-gradient(135deg, #1a56db 0%, #7e3af2 100%);
            padding: 40px 20px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            margin: 10px 0 0 0;
            font-size: 24px;
            font-weight: 700;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 30px;
            color: #374151;
        }
        .content h2 {
            font-size: 18px;
            margin-top: 0;
            color: #111827;
        }
        .content p {
            font-size: 14px;
            line-height: 1.6;
            color: #4b5563;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 14px;
        }
        .details-table th, .details-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #f3f4f6;
        }
        .details-table th {
            color: #6b7280;
            font-weight: 500;
            width: 35%;
        }
        .details-table td {
            color: #111827;
            font-weight: 600;
        }
        .total-row {
            background-color: #f9fafb;
        }
        .total-row th {
            color: #111827;
            font-weight: 700;
        }
        .total-row td {
            color: #1a56db;
            font-size: 16px;
            font-weight: 700;
        }
        .btn-wrapper {
            text-align: center;
            margin-top: 30px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #1a56db 0%, #7e3af2 100%);
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(26, 86, 219, 0.2);
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
            border-top: 1px solid #f3f4f6;
        }
        .footer a {
            color: #1a56db;
            text-decoration: none;
        }
        .icon {
            font-size: 40px;
            margin-bottom: 10px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">🎉</div>
            <h1>Donasi Berhasil!</h1>
            <p>Terima kasih atas kebaikan Anda</p>
        </div>
        <div class="content">
            <h2>Halo, {{ $donation->user->name }}</h2>
            <p>
                Donasi Anda telah berhasil kami terima dan status pembayaran telah diverifikasi. Uang donasi Anda akan segera disalurkan untuk program campaign di bawah ini. Semoga menjadi amal ibadah yang berlipat ganda.
            </p>

            <table class="details-table">
                <tr>
                    <th>ID Donasi</th>
                    <td>#DON-{{ $donation->id }}</td>
                </tr>
                <tr>
                    <th>Campaign</th>
                    <td>{{ $donation->campaign->title }}</td>
                </tr>
                <tr>
                    <th>Metode</th>
                    <td>{{ $donation->payment_method }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $donation->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</td>
                </tr>
                <tr class="total-row">
                    <th>Total Donasi</th>
                    <td>Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                </tr>
            </table>

            <div class="btn-wrapper">
                <a href="{{ url('/') }}" class="btn">Lihat Campaign Lainnya</a>
            </div>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Sistem Donasi Online. All rights reserved.</p>
            <p>Butuh bantuan? Hubungi kami di <a href="mailto:info@donasionline.id">info@donasionline.id</a></p>
        </div>
    </div>
</body>
</html>
