@php($menu = $menu ?? null)

@if ($errors->any())
    <div class="errors">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label>Nama menu
    <input type="text" name="name" value="{{ old('name', $menu?->name) }}" required>
</label>

<label>Deskripsi
    <textarea name="description" required>{{ old('description', $menu?->description) }}</textarea>
</label>

<label>Harga (Rupiah)
    <input type="number" name="price" min="1" step="1" value="{{ old('price', $menu?->price) }}" required>
</label>

<label>Kategori
    <select name="category" required>
        <option value="">Pilih kategori</option>
        @foreach (\App\Models\Menu::CATEGORIES as $category)
            <option value="{{ $category }}" @selected(old('category', $menu?->category) === $category)>{{ $category }}</option>
        @endforeach
    </select>
</label>

<label>Foto menu
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(! $menu)>
</label>
@if ($menu?->image_path)
    <img class="thumb" src="{{ asset('storage/'.$menu->image_path) }}" alt="{{ $menu->name }}">
    <p class="muted">Biarkan kosong jika tidak mengganti foto.</p>
@endif

<label>
    <input type="checkbox" name="is_available" value="1" @checked((bool) old('is_available', $menu?->is_available ?? true))>
    Tersedia
</label>
