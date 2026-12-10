@extends('layouts.app')

@section('title', 'Tambah Menu')

@section('content')
    <h1>Tambah Menu</h1>

    <form method="POST" action="{{ route('merchant.menus.store') }}" enctype="multipart/form-data">
        @csrf
        @include('merchant.menus._fields')

        <button type="submit">Simpan Menu</button>
        <a class="button secondary" href="{{ route('merchant.menus.index') }}">Batal</a>
    </form>
@endsection
