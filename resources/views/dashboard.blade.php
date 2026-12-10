@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <p>Masuk sebagai <strong>{{ auth()->user()->name }}</strong>
        ({{ auth()->user()->role === 'merchant' ? 'Merchant' : 'Kantor' }}).</p>

    @if (auth()->user()->role === 'merchant')
        <p>{{ auth()->user()->merchant?->company_name }}</p>

        <div class="grid">
            <a class="card" href="{{ route('merchant.profile.edit') }}">
                <h2>Profil Merchant</h2>
                <p class="muted">Kelola nama perusahaan, alamat, kontak, deskripsi, dan rekening.</p>
            </a>
            <a class="card" href="{{ route('merchant.menus.index') }}">
                <h2>Menu</h2>
                <p class="muted">Tambah, ubah, dan hapus menu katering.</p>
            </a>
        </div>
    @else
        <p>{{ auth()->user()->office?->company_name }}</p>

        <div class="card">
            <h2>Pencarian Katering</h2>
            <p class="muted">Pencarian katering, pemesanan, dan invoice akan tersedia pada tahap berikutnya.</p>
        </div>
    @endif
@endsection
