@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">

    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-header pb-0">
                    <h5>Edit Produk</h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('produk.update', $produk) }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')


                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control"
                                   value="{{ $produk->nama_produk }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ukuran</label>
                            <select name="ukuran" class="form-control" required>
                                <option value="">-- Pilih Ukuran --</option>
                                <option value="S"   {{ $produk->ukuran == 'S' ? 'selected' : '' }}>S</option>
                                <option value="M"   {{ $produk->ukuran == 'M' ? 'selected' : '' }}>M</option>
                                <option value="L"   {{ $produk->ukuran == 'L' ? 'selected' : '' }}>L</option>
                                <option value="XL"  {{ $produk->ukuran == 'XL' ? 'selected' : '' }}>XL</option>
                                <option value="XXL" {{ $produk->ukuran == 'XXL' ? 'selected' : '' }}>XXL</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control"
                                   value="{{ $produk->harga }}" required>
                        </div>





                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control"
                                   value="{{ $produk->stok }}" required>
                        </div>


                        <div class="d-flex justify-content-end">
                            <a href="{{ route('produk.index') }}" class="btn btn-secondary me-2">Kembali</a>
                            <button class="btn btn-primary">Simpan</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
