@extends('layouts.master')

@section('content')
<div class="container mt-4">

    <div class="card">
        <div class="card-header">
            <h4>Edit Kasir</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('kasir.update', $kasir->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Kasir</label>
                    <input type="text" name="nama" class="form-control"
                           value="{{ $kasir->nama }}" required>
                </div>

                <div class="mb-3">
                    <label>Email Kasir</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ $kasir->email }}" required>
                </div>

                <div class="mb-3">
                    <label>Password Baru (opsional)</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Kosongkan jika tidak ingin ganti password">
                </div>

                <button class="btn btn-success">Update</button>
            </form>
        </div>
    </div>

</div>
@endsection
