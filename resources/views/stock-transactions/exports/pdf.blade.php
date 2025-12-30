<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Riwayat Transaksi Stok</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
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
            font-size: 11px;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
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
        if($request->filled('transaction_type')) {
            $filterParts[] = 'Jenis: ' . ($request->transaction_type === 'in' ? 'Stok Masuk' : 'Stok Keluar');
        }
        if($request->filled('asset_filter')) {
            $asset = \App\Models\ConsumableAsset::withTrashed()->find($request->asset_filter);
            if($asset) {
                $filterParts[] = 'Aset: ' . $asset->nama_barang;
            }
        }
        if($request->filled('date_from') || $request->filled('date_to')) {
            $from = $request->filled('date_from') ? date('d/m/Y', strtotime($request->date_from)) : '...';
            $to = $request->filled('date_to') ? date('d/m/Y', strtotime($request->date_to)) : '...';
            $filterParts[] = 'Periode: ' . $from . ' s/d ' . $to;
        }
        $filterText = empty($filterParts) ? 'Semua Transaksi' : implode(', ', $filterParts);

        // Chunk transactions for pagination (10 per page)
        $chunkedTransactions = $transactions->chunk(10);
    @endphp

    @foreach ($chunkedTransactions as $chunkIndex => $chunk)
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

        <h3 style="text-align: center;">Laporan Riwayat Transaksi Stok</h3>
        <p style="text-align: center; margin-bottom: 15px;"><strong>{{ $filterText }}</strong></p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Stok Sebelum</th>
                    <th>Stok Sesudah</th>
                    <th>Penerima/Ket</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($chunk as $transaction)
                    <tr>
                        <td>{{ $counter++ }}</td>
                        <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                        <td>{{ $transaction->consumableAsset->nama_barang ?? 'Aset Dihapus' }}</td>
                        <td>{{ $transaction->transaction_type === 'in' ? 'Masuk' : 'Keluar' }}</td>
                        <td>{{ $transaction->transaction_type === 'in' ? '+' : '-' }}{{ number_format($transaction->quantity) }} {{ $transaction->consumableAsset->satuan ?? '' }}</td>
                        <td>{{ number_format($transaction->stock_before) }}</td>
                        <td>{{ number_format($transaction->stock_after) }}</td>
                        <td>
                            @if($transaction->transaction_type === 'out')
                                {{ $transaction->recipient_name }}
                                @if($transaction->purpose)
                                    ({{ $transaction->purpose }})
                                @endif
                            @else
                                {{ $transaction->notes ?: 'Penambahan stok' }}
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
