@extends('layouts.master')

@section('content')
<div class="container-fluid mt-4">

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Detail Penjualan</h5>



            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-sm">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card-body">

            <table class="table table-borderless">
                <tr>
                    <th width="180px">No Bon</th>
                    <td>: {{ $penjualan->nobon }}</td>
                </tr>

                <tr>
                    <th>Pelanggan</th>
                    <td>: {{ $penjualan->pelanggan->nama ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Kasir</th>
                    <td>: {{ $penjualan->kasir->nama ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Tanggal</th>
                    <td>: {{ $penjualan->tanggal }}</td>
                </tr>

                <tr>
                    <th>Total</th>
                    <td>: Rp {{ number_format($penjualan->total,0,',','.') }}</td>
                </tr>

                <tr>
                    <th>Diskon</th>
                    <td>: {{ $penjualan->diskon }}%</td>
                </tr>

                <tr>
                    <th>Total Akhir</th>
                    <td class="fw-bold text-success">
                        : Rp {{ number_format($penjualan->total_akhir,0,',','.') }}
                    </td>
                </tr>

                <tr>
                    <th>Bayar</th>
                    <td>: Rp {{ number_format($penjualan->bayar,0,',','.') }}</td>
                </tr>

                <tr>
                    <th>Kembali</th>
                    <td>: Rp {{ number_format($penjualan->kembali,0,',','.') }}</td>
                </tr>
                 <a href="{{ route('penjualan.struk', $penjualan->id) }}" class="btn btn-primary btn-sm" target="_blank">
            <i class="fa fa-print"></i> Cetak Struk
        </a>
            </table>

        </div>
    </div>

    <!-- DETAIL PRODUK -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <h6 class="mb-0 fw-bold">Detail Produk</h6>
        </div>

        <div class="table-responsive p-3">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th width="150px">Harga</th>
                        <th width="100px">Jumlah</th>
                        <th width="150px">Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($penjualan->detail_penjualans as $detail)
                    <tr>
                        <td>{{ $detail->produk->nama_produk }}</td>
                        <td>Rp {{ number_format($detail->produk->harga,0,',','.') }}</td>
                        <td>{{ $detail->jumlah }}</td>
                        <td class="fw-bold">Rp {{ number_format($detail->subtotal,0,',','.') }}</td>
                    </tr>

                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection
