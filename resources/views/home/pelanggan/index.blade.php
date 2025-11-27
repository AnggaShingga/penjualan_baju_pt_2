@extends('layouts.master')

@section('content')
<div class="container-fluid mt-4">

    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Data Pelanggan</h3>
                    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
                         <i class="fa-solid fa-plus"></i> Tambah Pelanggan
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>No Telp</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pelanggan as $p)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $p->nama }}</td>
                                    <td>{{ $p->alamat ?? '-' }}</td>
                                    <td>{{ $p->telepon ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('pelanggan.edit', $p->id) }}" class="btn btn-warning">
                                            <i class="fa-solid fa-pen-to-square"></i></a>

                                        <form action="{{ route('pelanggan.destroy', $p->id) }}" method="POST" class="d-inline">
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
                                    <td colspan="5" class="text-center">Belum ada data pelanggan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
