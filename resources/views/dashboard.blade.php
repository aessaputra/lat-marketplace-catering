@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <p>Signed in as {{ auth()->user()->name }} ({{ auth()->user()->role }}).</p>

    @if (auth()->user()->merchant)
        <p>Merchant: {{ auth()->user()->merchant->company_name }}</p>
    @elseif (auth()->user()->office)
        <p>Office: {{ auth()->user()->office->company_name }}</p>
    @endif

    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endsection
