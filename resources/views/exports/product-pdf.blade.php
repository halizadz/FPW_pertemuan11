<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekap Mutasi Stok Bulanan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: Arial, sans-serif; 
            font-size: 10px; 
            padding: 20px;
        }
        
        .header-main {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .header-logo {
            display: table-cell;
            width: 50px;
            vertical-align: top;
        }
        
        .header-logo img {
            max-width: 50px;
            max-height: 50px;
            height: auto;
            display: block;
        }
        
        .header-content {
            display: table-cell;
            text-align: center;
            vertical-align: top;
        }
        
        .company-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .doc-title {
            font-size: 18px;
            font-weight: bold;
            color: #c00;
            margin-bottom: 5px;
        }
        
        .info-row {
            font-size: 9px;
            margin: 3px 0;
        }
        
        .divider {
            border-top: 2px solid #000;
            margin: 15px 0;
        }
        
        .note {
            font-style: italic;
            font-size: 10px;
            margin: 8px 0;
            color: #333;
        }
        
        .data-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 5px; 
        }
        
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 6px 4px;
            text-align: center;
        }
        
        .data-table th {
            background: #e0e0e0;
            font-weight: bold;
            font-size: 10px;
        }
        
        .data-table td {
            font-size: 10px;
        }
        
        .text-left {
            text-align: left;
            padding-left: 5px;
        }
        
        .signature-section {
            margin-top: 20px;
            display: table;
            width: 100%;
        }
        
        .signature-box {
            display: table-cell;
            width: 33%;
            text-align: left;
            font-size: 9px;
        }
        
        .signature-title {
            margin-bottom: 3px;
            font-weight: bold;
        }
        
        .signature-line {
            margin-top: 60px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    @php
        use Carbon\Carbon;

        $logoPath = public_path('images/logo.png');
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $logoBase64 = base64_encode(file_get_contents($logoPath));
        }
    @endphp
    
    <div class="header-main">
        <div class="header-logo">
            @if($logoBase64)
                <img src="data:image/png;base64,{{ $logoBase64 }}" alt="Logo">
            @else
                <div style="font-size:8px;color:red;">Logo not found</div>
            @endif
        </div>
        <div class="header-content">
            <div class="company-name">PT. MILKO BEVERAGE INDUSTRY</div>
            <div class="doc-title">REKAP MUTASI STOCK BULANAN</div>
            <div class="info-row">
                <strong>Periode:</strong>
                <strong>
                @if($periode_mulai && $periode_selesai)
                    {{ Carbon::parse($periode_mulai)->format('d/m/Y') }} s/d {{ Carbon::parse($periode_selesai)->format('d/m/Y') }}
                @else
                    Tidak ada data
                @endif
                </strong>
            </div>
        </div>
    </div>
    
    <div class="divider"></div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 16%;">Name</th>
                <th style="width: 7%;">Unit</th>
                <th style="width: 10%;">Category</th>
                <th style="width: 18%;">Description</th>
                <th style="width: 7%;">Stock</th>
                <th style="width: 12%;">Producer</th>
                <th style="width: 14%;">Supplier</th>
                <th style="width: 12%;">Barang Masuk</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td class="text-left">{{ $p->product_name ?? '-' }}</td>
                <td>{{ $p->unit ?? '-' }}</td>
                <td class="text-left">{{ $p->type ?? '-' }}</td>
                <td class="text-left">{{ $p->information ?? '-' }}</td>
                <td>{{ $p->qty ?? 0 }}</td>
                <td class="text-left">{{ $p->producer ?? '-' }}</td>
                <td class="text-left">{{ $p->supplier ? $p->supplier->supplier_name : '-' }}</td>
                <td>{{ $p->created_at ? Carbon::parse($p->created_at)->format('d/m/Y') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="note">
        * Data ini bersifat rahasia, tanggal cetak: {{ now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-title">Dilaksanakan Oleh,</div>
            <div class="signature-line">_____________________</div>
            <div style="margin-top: 5px;"><strong>Logistik</strong></div>
        </div>
        <div class="signature-box">
            <div class="signature-title">Diketahui Oleh,</div>
            <div class="signature-line">_____________________</div>
            <div style="margin-top: 5px;"><strong>Kepala Depo</strong></div>
        </div>
        <div class="signature-box">
            <div class="signature-title">&nbsp;</div>
            <div class="signature-line">_____________________</div>
            <div style="margin-top: 5px;"><strong>Fin & ACC</strong></div>
        </div>
    </div>
</body>
</html>