@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <h1>Masuk</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>

        <label>Kata sandi
            <input type="password" name="password" required>
        </label>

        <button type="submit">Masuk</button>
    </form>

    <p>Belum punya akun? <a href="/register">Daftar</a></p>
@endsection
