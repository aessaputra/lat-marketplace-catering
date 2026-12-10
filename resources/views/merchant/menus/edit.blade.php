@extends('layouts.app')

@section('title', 'Ubah Menu')

@section('content')
    <h1>Ubah Menu</h1>

    <form method="POST" action="{{ route('merchant.menus.update', $menu) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('merchant.menus._fields', ['menu' => $menu])

        <button type="submit">Simpan Perubahan</button>
        <a class="button secondary" href="{{ route('merchant.menus.index') }}">Batal</a>
    </form>
@endsection
