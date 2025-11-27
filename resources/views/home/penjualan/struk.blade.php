<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body onload="window.print()">
<div style="width: 320px; margin: auto; font-family: monospace;">

    <div style="text-align: center;">
        <h3>GAAWEARR!!</h3>
        <p>Jl.Cilisung No.33</p>
        <hr>
    </div>

    <p>No Bon    : {{ $penjualan->nobon }}</p>
    <p>Tanggal   : {{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d/m/Y H:i') }}</p>
    <p>Kasir     : {{ $penjualan->kasir->nama ?? '-' }}</p>
    <p>Pelanggan : {{ $penjualan->pelanggan->nama ?? '-' }}</p>

    <hr>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="text-align:left;">Produk</th>
                <th style="text-align:center;">Qty</th>
                <th style="text-align:right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualan->detail_penjualans as $detail)
            <tr>
                <td>{{ $detail->produk->nama_produk }}</td>
                <td style="text-align:center;">{{ $detail->jumlah }}</td>
                <td style="text-align:right;">Rp {{ number_format($detail->subtotal,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <hr>
    <p>Total       : Rp {{ number_format($penjualan->total,0,',','.') }}</p>
    <p>Diskon      : {{ $penjualan->diskon }} %</p>
    <p>Total Akhir : Rp {{ number_format($penjualan->total_akhir,0,',','.') }}</p>
    <p>Bayar       : Rp {{ number_format($penjualan->bayar,0,',','.') }}</p>
    <p>Kembali     : Rp {{ number_format($penjualan->kembali,0,',','.') }}</p>

    <hr>
    <p style="text-align:center;">Terima kasih atas kunjungannya!</p>

    <div style="text-align:center; margin-top:10px;">
        <button onclick="window.print()" style="width:100%; padding:10px;">Cetak Struk</button>
    </div>

</div>
</body>
</html>
