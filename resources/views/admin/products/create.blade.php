@extends('layouts.admin')

@section('title', 'Tambah produk')
@section('heading', 'Tambah produk')

@section('content')
<div class="card card-soft" style="max-width:48rem">
    <div class="card-body p-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.products.store') }}" novalidate>
            @csrf
            @include('admin.products._form', ['product' => $product ?? new \App\Models\Product])
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-brand">Simpan</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection