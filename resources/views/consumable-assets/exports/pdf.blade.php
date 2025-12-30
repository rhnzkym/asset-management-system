<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Aset Habis Pakai</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 13px;
        }

        .kop-container {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            position: relative;
        }

        .kop-logo-left,
        .kop-logo-right {
            width: 80px;
            position: absolute;
            top: 0;
        }

        .kop-logo-left {
            left: 0;
        }

        .kop-logo-right {
            right: 0;
        }

        .kop-text {
            display: inline-block;
            width: 80%;
        }

        .kop-text h1 {
            margin: 2px;
            font-size: 20px;
            text-transform: uppercase;
        }

        .kop-text h2 {
            margin: 2px;
            font-size: 16px;
        }

        .kop-text p {
            margin: 2px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        thead {
            display: table-header-group;
        }

        .page-break {
            page-break-before: always;
        }
        
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
        
        .summary {
            margin-top: 20px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        
        .summary-item {
            display: inline-block;
            margin-right: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    @php
        $counter = 1;
        // Build filter text
        $filterParts = [];
        if($request->filled('search')) {
            $filterParts[] = 'Pencarian: ' . $request->search;
        }
        if($request->filled('satuan_filter')) {
            $filterParts[] = 'Satuan: ' . $request->satuan_filter;
        }
        if($request->filled('stok_min') || $request->filled('stok_max')) {
            $min = $request->filled('stok_min') ? $request->stok_min : '0';
            $max = $request->filled('stok_max') ? $request->stok_max : '∞';
            $filterParts[] = 'Stok: ' . $min . ' - ' . $max;
        }
        $filterText = empty($filterParts) ? 'Semua Aset Habis Pakai' : implode(', ', $filterParts);

        // Chunk assets for pagination (10 per page)
        $chunkedAssets = $assets->chunk(10);
    @endphp

    @foreach ($chunkedAssets as $chunkIndex => $chunk)
        @if ($chunkIndex > 0)
            <div class="page-break"></div>
        @endif

        <!-- HEADER / KOP -->
        <div class="kop-container">
            <img src="{{ public_path('images/jabar.png') }}" class="kop-logo-left">
            <img src="{{ public_path('images/smk.png') }}" class="kop-logo-right">
            <div class="kop-text">
                <h2>YAYASAN RAHMAT LIL ALAMIN</h2>
                <h1>SMK NAGRAK PURWAKARTA</h1>
                <p>TERAKREDITASI B</p>
                <p>420/1024/DIKMEN/2016</p>
                <p>TEKNIK KOMPUTER JARINGAN – AGRIBISNIS TANAMAN PANGAN DAN HORTIKULTURA</p>
                <p>Jln. Raya Nagrak RT.004/002 Desa Nagrak Kec. Darangdan Purwakarta – 41163</p>
                <p>Email: smknagrakpwk@gmail.com</p>
            </div>
        </div>

        <h3 style="text-align: center;">Laporan Aset Habis Pakai</h3>
        <p style="text-align: center; margin-bottom: 15px;"><strong>{{ $filterText }}</strong></p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kode Barang</th>
                    <th>Satuan</th>
                    <th>Stok Awal</th>
                    <th>Stok Saat Ini</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($chunk as $asset)
                    <tr>
                        <td>{{ $counter++ }}</td>
                        <td>{{ $asset->nama_barang }}</td>
                        <td>{{ $asset->kode_barang }}</td>
                        <td>{{ $asset->satuan }}</td>
                        <td>{{ number_format($asset->stok_awal) }}</td>
                        <td>{{ number_format($asset->stok_saat_ini) }}</td>
                        <td>
                            @if($asset->stok_saat_ini <= 10)
                                Rendah
                            @elseif($asset->stok_saat_ini <= 50)
                                Sedang
                            @else
                                Aman
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <div style="position: fixed; bottom: 0; width: 100%; border-top: 1px solid #000; padding-top: 10px; font-size: 10px;">
        <p>Dicetak oleh: {{ Auth::user()->nama }} ({{ date('d-m-Y H:i:s') }})</p>
    </div>
</body>
</html>
