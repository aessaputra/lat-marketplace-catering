@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>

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

        <label>Password
            <input type="password" name="password" required>
        </label>

        <button type="submit">Login</button>
    </form>

    <p>New here? <a href="/register">Register</a></p>
@endsection
