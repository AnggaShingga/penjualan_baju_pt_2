@extends('layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="card shadow">
        <div class="card-header">
            <h3 class="mb-0">Tambah Penjualan</h3>
        </div>

        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('penjualan.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>No Bon</label>
                        <input type="text" name="nobon" class="form-control" value="{{ 'NB'.time() }}" readonly>
                    </div>

                    <div class="col-md-4">
                     <label class="form-label">Kasir</label>
                      <select name="kasir_id" class="form-control" required>
                     <option value="">-- Pilih Kasir --</option>
                     @foreach($kasir as $k)
                     <option value="{{ $k->id }}">{{ $k->nama }}</option>
                     @endforeach
                     </select>

                    </div>

                    <div class="col-md-4">
                        <label>Pelanggan</label>
                        <select name="pelanggan_id" class="form-control" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($pelanggan as $p)
                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>


                    </div>




                    <div class="row mb-3">
                         <div class="col-md-4">
                        <label>Diskon (%)</label>
                        <input type="number" name="diskon" id="diskon" class="form-control" min="0" max="98" value="0">
                    </div>
                     <div class="col-md-4">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ \Carbon\Carbon::now()->toDateString() }}" required>
                </div>
                    </div>

                </div>



                <h5>Produk</h5>

                <div id="produk-container">

                    <!-- ROW PRODUK -->
                    <div class="row mb-2 product-row">
                        <div class="col-md-5">
                            <select name="produk_id[]" class="form-control produk-select" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($produk as $p)
                                    <option value="{{ $p->id }}" data-nama="{{ $p->nama_produk }}" data-harga="{{ $p->harga }}">
                                        {{ $p->nama_produk }} - Rp{{ number_format($p->harga) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <input type="number" name="jumlah[]" class="form-control jumlah" min="1" value="1" required>
                        </div>

                        <div class="col-md-3">
                            <input type="text" class="form-control subtotal" readonly>
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-remove">Hapus</button>
                        </div>
                    </div>

                </div>

                <button type="button" class="btn btn-primary my-3" id="btn-add">+ Tambah Produk</button>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Total</label>
                        <input type="text" id="total" class="form-control" readonly>
                    </div>

                    <div class="col-md-4">
                        <label>Total Akhir (Setelah Diskon)</label>
                        <input type="text" id="total_akhir" class="form-control" readonly>
                    </div>

                    <div class="col-md-4">
                        <label>Bayar</label>
                        <input type="number" name="bayar" id="bayar" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Kembali</label>
                        <input type="text" id="kembali" class="form-control" readonly>
                    </div>
                </div>
                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary me-2">Kembali</a>
                <button class="btn btn-success" type="submit">Simpan</button>


            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// Fungsi untuk menghitung subtotal per produk
function hitungSubtotal(row) {
    let harga = parseInt(row.find('.produk-select option:selected').data('harga')) || 0;
    let jumlah = parseInt(row.find('.jumlah').val()) || 0;
    let subtotal = harga * jumlah;
    row.find('.subtotal').val(subtotal);
}

// Fungsi untuk menghitung total, total akhir (setelah diskon), dan kembalian
function hitungTotal() {
    let total = 0;

    // Loop untuk menghitung total dari semua produk
    $('.subtotal').each(function () {
        total += parseInt($(this).val()) || 0;
    });

    $('#total').val(total);

    let diskon = parseInt($('#diskon').val()) || 0;
    let total_akhir = total - (total * diskon / 100);

    $('#total_akhir').val(total_akhir);

    let bayar = parseInt($('#bayar').val()) || 0;
    let kembali = bayar - total_akhir;

    $('#kembali').val(kembali);
}

// Hitung otomatis saat pilih produk & jumlah berubah
$(document).on('change', '.produk-select', function () {
    let row = $(this).closest('.product-row');
    hitungSubtotal(row);
    hitungTotal();
});

$(document).on('input', '.jumlah', function () {
    let row = $(this).closest('.product-row');
    hitungSubtotal(row);
    hitungTotal();
});

$('#diskon, #bayar').on('input', function () {
    hitungTotal();
});

// Tambah baris produk
$('#btn-add').click(function () {
    let row = `
    <div class="row mb-2 product-row">
        <div class="col-md-5">
            <select name="produk_id[]" class="form-control produk-select" required>
                <option value="">-- Pilih Produk --</option>
                @foreach ($produk as $p)
                    <option value="{{ $p->id }}" data-nama="{{ $p->nama_produk }}" data-harga="{{ $p->harga }}">
                        {{ $p->nama_produk }} - Rp{{ number_format($p->harga) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <input type="number" name="jumlah[]" class="form-control jumlah" min="1" value="1" required>
        </div>

        <div class="col-md-3">
            <input type="text" class="form-control subtotal" readonly>
        </div>

        <div class="col-md-2">
            <button type="button" class="btn btn-danger btn-remove">Hapus</button>
        </div>
    </div>
    `;
    $('#produk-container').append(row);
});

// Hapus baris produk
$(document).on('click', '.btn-remove', function () {
    $(this).closest('.product-row').remove();
    hitungTotal();
});

</script>

@endsection
