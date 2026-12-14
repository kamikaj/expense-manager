@extends('layouts.app')
@section('title', __('Rejestracja'))
@section('content')
<h1>{{ __('Rejestracja') }}</h1>
<form method="post" action="{{ route('register') }}" class="card">
    @csrf
    <label for="name">{{ __('Imię i nazwisko') }}</label>
    <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="100" required>
    @error('name')<p class="error">{{ $message }}</p>@enderror

    <label for="email">{{ __('E-mail') }}</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" required>
    @error('email')<p class="error">{{ $message }}</p>@enderror

    <label for="password">{{ __('Hasło') }}</label>
    <input id="password" name="password" type="password" minlength="8" required>
    @error('password')<p class="error">{{ $message }}</p>@enderror

    <label for="password_confirmation">{{ __('Powtórz hasło') }}</label>
    <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required>

    <button type="submit">{{ __('Zarejestruj') }}</button>
    <p>{{ __('Masz konto?') }} <a href="{{ route('login') }}">{{ __('Zaloguj się') }}</a></p>
</form>
@endsection