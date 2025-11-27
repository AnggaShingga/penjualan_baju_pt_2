@extends('layouts.master')

@section('content')
<div class="container-fluid mt-4">

    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Data Penjualan</h3>
            <a href="{{ route('penjualan.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Tambah Penjualan
            </a>
        </div>

        <div class="table-responsive p-3">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No Bon</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total Akhir</th>
                        <th>Bayar</th>
                        <th>Kembali</th>
                        <th width="150px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penjualan as $p)
                    <tr>
                        <td>{{ $p->nobon }}</td>
                        <td>{{ $p->pelanggan->nama ?? '-' }}</td>
                        <td>{{ $p->tanggal }}</td>
                        <td>Rp {{ number_format($p->total_akhir) }}</td>
                        <td>Rp {{ number_format($p->bayar) }}</td>
                        <td>Rp {{ number_format($p->kembali) }}</td>
                        <td>
                            <!-- DETAIL -->
                            <a href="{{ route('penjualan.show', $p->id) }}" class="btn btn-info btn-sm">
                                <i class="fa-solid fa-eye"></i>
                            </a>

                            <!-- HAPUS -->
                            <form action="{{ route('penjualan.destroy', $p->id) }}" method="POST"
                                  style="display:inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus penjualan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data penjualan</td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection
