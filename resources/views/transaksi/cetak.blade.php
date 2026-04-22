<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Transaksi - {{ $transaksi->kode_transaksi }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            padding: 20px;
            width: 80mm;
            margin: 0 auto;
            background-color: #f5f5f5;
        }
        
        .struk {
            background: white;
            border: 2px dashed #333;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .header h2 {
            font-size: 18px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .header p {
            font-size: 11px;
            margin: 2px 0;
            color: #333;
        }
        
        .info {
            margin-bottom: 15px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-size: 11px;
        }
        
        .info-label {
            font-weight: bold;
            width: 40%;
        }
        
        .info-value {
            width: 60%;
            text-align: right;
        }
        
        .divider {
            border-top: 1px dashed #333;
            margin: 12px 0;
        }
        
        .items {
            margin-bottom: 15px;
        }
        
        .item-header {
            font-weight: bold;
            border-bottom: 1px solid #333;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }
        
        .item-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-size: 11px;
        }
        
        .total {
            border-top: 2px dashed #333;
            padding-top: 12px;
            margin-top: 12px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 15px;
            margin: 5px 0;
        }
        
        .footer {
            text-align: center;
            border-top: 2px dashed #333;
            padding-top: 12px;
            margin-top: 15px;
            font-size: 10px;
        }
        
        .footer p {
            margin: 3px 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-proses {
            background-color: #ffc107;
            color: #000;
        }
        
        .status-selesai {
            background-color: #28a745;
            color: #fff;
        }
        
        .status-diambil {
            background-color: #17a2b8;
            color: #fff;
        }
        
        .status-pending {
            background-color: #6c757d;
            color: #fff;
        }
        
        @media print {
            body {
                width: 80mm;
                background-color: white;
                padding: 0;
            }
            
            .struk {
                border: none;
                padding: 10px;
            }
            
            .no-print {
                display: none !important;
            }
        }
        
        .btn-container {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .btn-print {
            background-color: #007bff;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .btn-print:hover {
            background-color: #0056b3;
        }
        
        .btn-print:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>
    <div class="btn-container no-print">
        <button onclick="window.print()" class="btn-print">
            🖨️ CETAK STRUK
        </button>
    </div>

    <div class="struk">
        <div class="header">
            <h2>RASHCLEAN</h2>
            <p>Jl. STADION, Perdagangan</p>
            <p>Telp: 0812-3456-7890</p>
            <p>WA: 0812-3456-7890</p>
        </div>

        <div class="info">
            <div class="info-row">
                <span class="info-label">No. Transaksi</span>
                <span class="info-value">{{ $transaksi->kode_transaksi }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal</span>
                <span class="info-value">{{ $transaksi->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Customer</span>
                <span class="info-value">{{ $transaksi->nama_customer }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">No. HP</span>
                <span class="info-value">{{ $transaksi->no_hp }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    <span class="status-badge status-{{ $transaksi->status }}">
                        {{ $transaksi->status }}
                    </span>
                </span>
            </div>
        </div>

        <div class="divider"></div>

        <div class="items">
            <div class="item-header">DETAIL LAYANAN</div>
            
            <div class="item-row">
                <span style="font-weight: bold;">Service:</span>
                <span>{{ $transaksi->service->nama_service }}</span>
            </div>
            <div class="item-row">
                <span>Berat</span>
                <span>{{ $transaksi->berat }} Kg</span>
            </div>
            <div class="item-row">
                <span>Harga/Kg</span>
                <span>Rp {{ number_format($transaksi->harga_per_kilo, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="total">
            <div class="total-row">
                <span>TOTAL BAYAR</span>
                <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="footer">
            <p><strong>Terima kasih atas kepercayaan Anda!</strong></p>
            <p>Kenyamanan anda adalah kepuasan bagi kami.</p>
            <p>Harap simpan struk ini sebagai bukti pengambilan</p>
            <p>=============================</p>
            <p>Cucian Bersih, Pelayanan Memuaskan</p>
        </div>
    </div>

    <script>
        // Optional: Auto print saat halaman dibuka
        // Uncomment baris di bawah jika ingin auto print
        // window.onload = function() { 
        //     window.print(); 
        // }
    </script>
</body>
</html>