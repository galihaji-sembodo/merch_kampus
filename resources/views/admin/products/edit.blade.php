@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Edit Produk</h2>

    <form action="{{ route('admin.products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

        @include('admin.products._form', ['product' => $product])

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
