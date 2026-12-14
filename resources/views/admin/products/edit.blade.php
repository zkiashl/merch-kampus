<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | Admin Merch Kampus</title>
    <link rel="stylesheet" href="{{ asset('css/merch.css') }}">
</head>
<body>
    <main style="max-width: 640px; margin: 2rem auto; padding: 1.5rem;">
        <h1>Edit Produk</h1>
        <p><a href="{{ route('admin.products.index') }}">← Kembali ke daftar produk</a></p>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 0.75rem 1rem; border-radius: 6px; margin-bottom: 1rem;">
                <ul style="margin: 0; padding-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1rem;">
                <label for="name" style="display: block; margin-bottom: 0.25rem;">Nama Produk</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required style="width: 100%; padding: 0.5rem;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="category" style="display: block; margin-bottom: 0.25rem;">Kategori</label>
                <input type="text" id="category" name="category" value="{{ old('category', $product->category) }}" required style="width: 100%; padding: 0.5rem;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="price" style="display: block; margin-bottom: 0.25rem;">Harga (Rp)</label>
                <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" required style="width: 100%; padding: 0.5rem;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="stock" style="display: block; margin-bottom: 0.25rem;">Stok</label>
                <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required style="width: 100%; padding: 0.5rem;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="description" style="display: block; margin-bottom: 0.25rem;">Deskripsi</label>
                <textarea id="description" name="description" rows="4" style="width: 100%; padding: 0.5rem;">{{ old('description', $product->description) }}</textarea>
            </div>

            <div style="margin-bottom: 1rem;">
                <label>
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                    Produk unggulan
                </label>
            </div>

            <button type="submit" style="padding: 0.6rem 1.2rem; cursor: pointer;">Simpan Perubahan</button>
        </form>
    </main>
</body>
</html>