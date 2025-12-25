<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Download Produk - {{ $productName }}</title>
    <style>
        body {
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(13, 17, 100, 0.1);
            border: 1px solid rgba(13, 17, 100, 0.05);
        }
        .header {
            background: linear-gradient(135deg, #0D1164 0%, #17313E 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }
        .header p {
            margin: 15px 0 0 0;
            font-size: 18px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 20px;
            margin-bottom: 25px;
            color: #1e293b;
            font-weight: 500;
        }
        .order-info {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 16px;
            padding: 25px;
            margin: 25px 0;
            border: 1px solid #e2e8f0;
            position: relative;
        }
        .order-info::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(135deg, #0D1164 0%, #17313E 100%);
            border-radius: 16px 0 0 16px;
        }
        .order-info h3 {
            margin: 0 0 20px 0;
            color: #0f172a;
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .order-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .order-table td {
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        .order-table tr:last-child td {
            border-bottom: none;
            font-weight: 700;
            font-size: 16px;
            color: #059669;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            padding: 12px 16px;
            border-radius: 8px;
        }
        .order-table tr:last-child {
            display: block;
            margin-top: 8px;
        }
        .order-table tr:last-child td {
            display: inline-block;
            width: auto;
            border-bottom: none;
        }
        .info-label {
            font-weight: 500;
            color: #64748b;
            width: 45%;
            font-size: 14px;
        }
        .info-value {
            font-weight: 600;
            color: #0f172a;
            text-align: right;
            width: 55%;
            font-size: 14px;
        }
        .total-label {
            font-weight: 700;
            color: #059669;
        }
        .total-value {
            font-weight: 700;
            color: #059669;
            float: right;
        }
        .download-section {
            background: linear-gradient(135deg, #0D1164 0%, #17313E 100%);
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
            position: relative;
            overflow: hidden;
        }
        .download-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
        }
        .download-section h3 {
            color: white;
            margin: 0 0 15px 0;
            font-size: 22px;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }
        .download-section p {
            color: rgba(255, 255, 255, 0.9);
            margin: 0 0 25px 0;
            font-size: 16px;
            position: relative;
            z-index: 1;
        }
        .download-btn {
            display: inline-block;
            background-color: #ffffff;
            color: #0D1164;
            padding: 16px 32px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            position: relative;
            z-index: 1;
            border: 2px solid transparent;
        }
        .download-btn:hover {
            background-color: #f8fafc;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
        }
        .note {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border: 1px solid #f59e0b;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
            color: #92400e;
            position: relative;
        }
        .note::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #f59e0b;
            border-radius: 12px 0 0 12px;
        }
        .note strong {
            color: #78350f;
            font-weight: 600;
        }
        .footer {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            font-size: 14px;
            position: relative;
        }
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.2) 50%, transparent 100%);
        }
        .footer p {
            margin: 8px 0;
            opacity: 0.9;
        }
        .footer a {
            color: #60a5fa;
            text-decoration: none;
            font-weight: 500;
        }
        .footer a:hover {
            color: #93c5fd;
        }
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .container {
                margin: 0;
                border-radius: 16px;
            }
            .header {
                padding: 30px 20px;
            }
            .header h1 {
                font-size: 26px;
            }
            .header p {
                font-size: 16px;
            }
            .content {
                padding: 30px 20px;
            }
            .order-info, .download-section {
                padding: 20px;
            }
            .info-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
                padding: 16px 0;
            }
            .info-row:last-child {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
            .download-btn {
                padding: 14px 28px;
                font-size: 15px;
            }
            .greeting {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div style="font-size: 48px; margin-bottom: 15px;">🎉</div>
            <h1>Produk Siap Didownload!</h1>
            <p>Terima kasih atas pembelian Anda</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Halo <strong>{{ $customerName }}</strong>,
            </div>

            <p>Selamat! Pembayaran Anda telah berhasil dikonfirmasi dan produk digital Anda sudah siap untuk didownload.</p>

            <!-- Order Information -->
            <div class="order-info">
                <h3>📋 Informasi Pesanan</h3>
                <table class="order-table">
                    <tr>
                        <td class="info-label">Nomor Pesanan:</td>
                        <td class="info-value">{{ $orderNumber }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Nama Produk:</td>
                        <td class="info-value">{{ $productName }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Variant Produk:</td>
                        <td class="info-value">{{ $productVariant }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Harga Produk:</td>
                        <td class="info-value">Rp {{ number_format($productPrice, 0, ',', '.') }}</td>
                    </tr>
                    @if($productDiscount > 0)
                    <tr>
                        <td class="info-label">Harga Diskon:</td>
                        <td class="info-value">Rp {{ number_format($productDiscount, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    @if($serviceFee > 0)
                    <tr>
                        <td class="info-label">Biaya Layanan:</td>
                        <td class="info-value">+ Rp {{ number_format($serviceFee, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    @if($voucherDiscount > 0)
                    <tr>
                        <td class="info-label">Diskon Voucher:</td>
                        <td class="info-value">- Rp {{ number_format($voucherDiscount, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="total-label">Total Pembayaran:</td>
                        <td class="total-value">Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>

            <!-- Download Section -->
            <div class="download-section">
                <div style="font-size: 32px; margin-bottom: 15px;">📦</div>
                <h3>Download Produk Anda</h3>
                <p>Klik tombol di bawah ini untuk mengunduh produk yang telah Anda beli:</p>
                <a href="{{ $downloadUrl }}" class="download-btn" target="_blank">
                    📥 Download Sekarang
                </a>
            </div>

            <!-- Important Note -->
            <div class="note">
                <strong>📌 Catatan Penting:</strong><br>
                • Link download ini berlaku selamanya<br>
                • Simpan email ini sebagai bukti pembelian<br>
                • Jika mengalami masalah dalam download, silakan hubungi customer service kami<br>
                • Produk yang sudah dibeli tidak dapat dikembalikan
            </div>

             <!-- Transaction History Link -->
            <div class="download-section" style="margin-top: 10px;">
                <div style="font-size: 32px; margin-bottom: 15px;">📄</div>
                <h3>Bukti Transaksi</h3>
                <p>Klik tombol di bawah ini untuk melihat riwayat transaksi Anda:</p>
                <a href="{{ route('payment.success', $order->token) }}" class="download-btn" target="_blank">
                    📋 Detail Transaksi
                </a>
            </div>

            <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-radius: 16px; padding: 25px; margin: 30px 0; text-align: center; border: 1px solid #e2e8f0;">
                <div style="font-size: 24px; margin-bottom: 15px;">💬</div>
                <p style="margin: 0 0 15px 0; color: #475569; font-size: 16px;">Jika Anda memiliki pertanyaan atau membutuhkan bantuan, jangan ragu untuk menghubungi tim support kami.</p>
            </div>

            <div style="text-align: center; margin-top: 40px; padding-top: 30px; border-top: 1px solid #e2e8f0;">
                <p style="margin: 0; color: #64748b; font-size: 16px;">
                    Salam hangat,<br>
                    <strong style="color: #0f172a; font-size: 18px;">Tim {{ config('app.name') }}</strong>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>{{ config('app.name') }}</strong></p>
            <p>Email: {{ config('mail.from.address') }}</p>
            <p>Website: <a href="{{ config('app.url') }}">{{ config('app.url') }}</a></p>
            <p style="margin-top: 15px; font-size: 12px; opacity: 0.8;">
                Email ini dikirim secara otomatis, mohon tidak membalas email ini.
            </p>
        </div>
    </div>
</body>
</html>