@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <h1>Daftar</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/register">
        @csrf

        <label>Nama akun
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label>

        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>

        <label>Kata sandi
            <input type="password" name="password" required>
        </label>

        <label>Konfirmasi kata sandi
            <input type="password" name="password_confirmation" required>
        </label>

        <label>Peran
            <select name="role" required>
                <option value="office" @selected(old('role') === 'office')>Kantor</option>
                <option value="merchant" @selected(old('role') === 'merchant')>Merchant</option>
            </select>
        </label>

        <label>Nama perusahaan
            <input type="text" name="company_name" value="{{ old('company_name') }}" required>
        </label>

        <label>Nomor telepon
            <input type="text" name="phone" value="{{ old('phone') }}" required>
        </label>

        <label>Alamat
            <input type="text" name="address" value="{{ old('address') }}" required>
        </label>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="/login">Masuk</a></p>
@endsection
