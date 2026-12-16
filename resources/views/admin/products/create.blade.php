@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Tambah Produk</h2>

    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf

        @include('admin.products._form', ['product' => null])

        <button type="submit" class="btn btn-primary">
            Simpan Produk
        </button>

        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection