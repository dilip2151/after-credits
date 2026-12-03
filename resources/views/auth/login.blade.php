@extends('auth.layout')

@section('title', 'Log in')

@section('content')
    <h1 id="account-title">Welcome back</h1>

    <p class="intro">
        Log in to access your personal movie watchlist.
    </p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <label for="email">Email address</label>

            <input id="email"
                   name="email"
                   type="email"
                   value="{{ old('email') }}"
                   autocomplete="username"
                   maxlength="255"
                   required
                   @error('email')
                       aria-invalid="true"
                       aria-describedby="email-error"
                   @enderror>

            @error('email')
                <p id="email-error" class="error" role="alert">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password</label>

            <input id="password"
                   name="password"
                   type="password"
                   autocomplete="current-password"
                   maxlength="72"
                   required
                   @error('password')
                       aria-invalid="true"
                       aria-describedby="password-error"
                   @enderror>

            @error('password')
                <p id="password-error" class="error" role="alert">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <button type="submit">Log in</button>
    </form>

    <p class="account-link">
        <a href="{{ route('register') }}">Create an account</a>
    </p>
@endsection