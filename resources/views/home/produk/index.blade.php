@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">

                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h5>Data Produk</h5>
                    <a href="{{ route('produk.create') }}" class="btn btn-primary">
                          <i class="fa-solid fa-plus"></i> Tambah Produk</a>
                </div>

                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">

                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Nama Produk</th>
                                    <th>Harga</th>
                                    <th>Ukuran</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($produk as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                     <td>
                                        @if ($item->gambar)
                                            <img src="{{ asset('uploads/produk/'.$item->gambar) }}" width="60" class="rounded">
                                        @else
                                            <span class="text-secondary">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->nama_produk }}</td>
                                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td>{{ $item->ukuran }}</td>
                                    <td>{{ $item->stok }}</td>

                                    <td >
                                        <a href="{{ route('produk.edit', $item->id) }}" class="btn btn-warning">
                                             <i class="fa-solid fa-pen-to-square"></i></a>

                                        <form action="{{ route('produk.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger">
                                               <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada produk
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>

                        </table>

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
