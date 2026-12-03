@extends('auth.layout')

@section('title', 'Create an account')

@section('content')
    <h1 id="account-title">Create an account</h1>

    <p class="intro">
        Keep your own list of films to watch and films you’ve watched.
    </p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field">
            <label for="name">Name</label>

            <input id="name"
                   name="name"
                   type="text"
                   value="{{ old('name') }}"
                   autocomplete="name"
                   maxlength="100"
                   required
                   @error('name')
                       aria-invalid="true"
                       aria-describedby="name-error"
                   @enderror>

            @error('name')
                <p id="name-error" class="error" role="alert">
                    {{ $message }}
                </p>
            @enderror
        </div>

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
                   autocomplete="new-password"
                   minlength="12"
                   maxlength="72"
                   required
                   aria-describedby="password-help{{ $errors->has('password') ? ' password-error' : '' }}"
                   @error('password')
                       aria-invalid="true"
                   @enderror>

            <p id="password-help" class="help">
                Use 12–72 characters. Choose a password you don’t use elsewhere.
            </p>

            @error('password')
                <p id="password-error" class="error" role="alert">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirm password</label>

            <input id="password_confirmation"
                   name="password_confirmation"
                   type="password"
                   autocomplete="new-password"
                   minlength="12"
                   maxlength="72"
                   required>
        </div>

        <button type="submit">Create account</button>
    </form>

    <p class="account-link">
        <a href="{{ route('login') }}">Already have an account? Log in</a>
    </p>
@endsection