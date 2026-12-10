@extends('layouts.app')

@section('title', 'Cari Katering')

@section('content')
    <h1>Cari Katering</h1>

    <form method="GET" action="{{ route('catalog.index') }}" class="card">
        <label>Kata kunci
            <input type="text" name="q" value="{{ $keyword }}" placeholder="Nama katering atau menu">
        </label>
        <label>Lokasi
            <input type="text" name="location" value="{{ $location }}" placeholder="Alamat">
        </label>
        <label>Kategori
            <select name="category">
                <option value="">Semua kategori</option>
                @foreach (\App\Models\Menu::CATEGORIES as $option)
                    <option value="{{ $option }}" @selected($category === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </label>
        <div class="actions">
            <button type="submit">Cari</button>
            <a class="button secondary" href="{{ route('catalog.index') }}">Reset</a>
        </div>
    </form>

    <div class="grid" style="margin-top: 1rem;">
        @forelse ($merchants as $merchant)
            <div class="card">
                <h2>{{ $merchant->company_name }}</h2>
                <p class="muted">{{ $merchant->address }}</p>
                @if ($merchant->description)
                    <p>{{ $merchant->description }}</p>
                @endif
                <ul>
                    @foreach ($merchant->menus->take(3) as $menu)
                        <li>{{ $menu->name }}, {{ $menu->category }}, Rp {{ number_format($menu->price, 0, ',', '.') }}</li>
                    @endforeach
                </ul>
                @if ($merchant->menus->count() > 3)
                    <p class="muted">+{{ $merchant->menus->count() - 3 }} menu lain</p>
                @endif
            </div>
        @empty
            <p>Katering tidak ditemukan.</p>
        @endforelse
    </div>
@endsection
