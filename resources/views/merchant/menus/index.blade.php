@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <h1>Menu</h1>
        <a class="button" href="{{ route('merchant.menus.create') }}">Tambah Menu</a>
    </div>

    @if ($menus->isEmpty())
        <p class="muted">Belum ada menu. Tambahkan menu pertama Anda.</p>
    @else
        <div class="grid">
            @foreach ($menus as $menu)
                <div class="card">
                    @if ($menu->image_path)
                        <img class="thumb" src="{{ asset('storage/'.$menu->image_path) }}" alt="{{ $menu->name }}">
                    @endif

                    <h2>{{ $menu->name }}</h2>
                    <p class="muted">{{ $menu->category }}</p>
                    <p>Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                    <p>
                        <span class="badge {{ $menu->is_available ? 'ok' : 'off' }}">
                            {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                        </span>
                    </p>

                    <div class="actions">
                        <a class="button secondary" href="{{ route('merchant.menus.edit', $menu) }}">Ubah</a>

                        <form method="POST" action="{{ route('merchant.menus.availability', $menu) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="secondary">
                                {{ $menu->is_available ? 'Tandai Habis' : 'Tandai Tersedia' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('merchant.menus.destroy', $menu) }}"
                              onsubmit="return confirm('Hapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
