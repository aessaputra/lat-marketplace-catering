@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Register</h1>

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

        <label>Account name
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label>

        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>

        <label>Password
            <input type="password" name="password" required>
        </label>

        <label>Confirm password
            <input type="password" name="password_confirmation" required>
        </label>

        <label>Role
            <select name="role" required>
                <option value="office" @selected(old('role') === 'office')>Office</option>
                <option value="merchant" @selected(old('role') === 'merchant')>Merchant</option>
            </select>
        </label>

        <label>Company name
            <input type="text" name="company_name" value="{{ old('company_name') }}" required>
        </label>

        <label>Phone
            <input type="text" name="phone" value="{{ old('phone') }}" required>
        </label>

        <label>Address
            <input type="text" name="address" value="{{ old('address') }}" required>
        </label>

        <button type="submit">Register</button>
    </form>

    <p>Already registered? <a href="/login">Login</a></p>
@endsection
