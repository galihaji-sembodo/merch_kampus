{{-- Form tambah dan edit produk --}}
<div class="row g-3">

    {{-- Nama produk --}}
    <div class="col-md-8">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="name"
            value="{{ old('name', $product->name ?? '') }}"
            class="form-control" required>
        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Kategori --}}
    <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <select name="category" class="form-select" required>
            <option value="">Pilih kategori</option>
            @foreach (array_keys(\App\Models\Product::CATEGORIES) as $name)
                <option value="{{ $name }}"
                    @selected(old('category', $product->category ?? '') == $name)>
                    {{ $name }}
                </option>
            @endforeach
        </select>
        @error('category')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Harga --}}
    <div class="col-md-6">
        <label class="form-label">Harga</label>
        <input type="number" name="price"
            value="{{ old('price', $product->price ?? '') }}"
            class="form-control" min="0" required>
        @error('price')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Stok --}}
    <div class="col-md-6">
        <label class="form-label">Stok</label>
        <input type="number" name="stock"
            value="{{ old('stock', $product->stock ?? 0) }}"
            class="form-control" min="0" required>
        @error('stock')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Produk unggulan --}}
    <div class="col-12">
        <div class="form-check">
            <input type="checkbox" name="is_featured" value="1"
                class="form-check-input" id="is_featured"
                @checked(old('is_featured', $product->is_featured ?? false))>

            <label class="form-check-label" for="is_featured">
                Jadikan produk unggulan
            </label>
        </div>
    </div>

</div>
