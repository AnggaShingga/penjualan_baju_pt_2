@extends('layouts.master')

@section('content')
<div class="container-fluid mt-4">

    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Data Kasir</h3>
                    <a href="{{ route('kasir.create') }}" class="btn btn-primary">
                         <i class="fa-solid fa-plus"></i> Tambah Kasir
                    </a>
                </div>

                <div class="table-reskonsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kasir as $k)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $k->nama }}</td>
                                    <td>{{ $k->email ?? '-' }}</td>
                                    <td>{{ $k->password ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('kasir.edit', $k->id) }}" class="btn btn-warning">
                                            <i class="fa-solid fa-pen-to-square"></i></a>

                                        <form action="{{ route('kasir.destroy', $k->id) }}" method="POST" class="d-inline">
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
                                    <td colspan="5" class="text-center">Belum ada data kasir</td>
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
