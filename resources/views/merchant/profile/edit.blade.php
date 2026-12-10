@extends('layouts.app')

@section('title', 'Profil Merchant')

@section('content')
    <h1>Profil Merchant</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('merchant.profile.update') }}">
        @csrf
        @method('PUT')

        <label>Nama perusahaan
            <input type="text" name="company_name" value="{{ old('company_name', $merchant->company_name) }}" required>
        </label>

        <label>Nomor telepon
            <input type="text" name="phone" value="{{ old('phone', $merchant->phone) }}" required>
        </label>

        <label>Alamat
            <textarea name="address" required>{{ old('address', $merchant->address) }}</textarea>
        </label>

        <label>Deskripsi
            <textarea name="description">{{ old('description', $merchant->description) }}</textarea>
        </label>

        <label>Nama bank
            <input type="text" name="bank_name" value="{{ old('bank_name', $merchant->bank_name) }}">
        </label>

        <label>Nomor rekening
            <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $merchant->bank_account_number) }}">
        </label>

        <label>Nama pemilik rekening
            <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $merchant->bank_account_name) }}">
        </label>

        <button type="submit">Simpan Profil</button>
        <a class="button secondary" href="{{ route('merchant.dashboard') }}">Kembali</a>
    </form>
@endsection
