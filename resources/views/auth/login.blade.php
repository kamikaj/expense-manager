@extends('layouts.app')
@section('title', __('Logowanie'))
@section('content')
<h1>{{ __('Logowanie') }}</h1>
<form method="post" action="{{ route('login') }}" class="card">
    @csrf
    <label for="email">{{ __('E-mail') }}</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" required>
    @error('email')<p class="error">{{ $message }}</p>@enderror

    <label for="password">{{ __('Hasło') }}</label>
    <input id="password" name="password" type="password" required>
    @error('password')<p class="error">{{ $message }}</p>@enderror

    <label class="inline"><input type="checkbox" name="remember" value="1"> {{ __('Zapamiętaj mnie') }}</label>

    <button type="submit">{{ __('Zaloguj') }}</button>
    <p>{{ __('Nie masz konta?') }} <a href="{{ route('register') }}">{{ __('Zarejestruj się') }}</a></p>
</form>
@endsection