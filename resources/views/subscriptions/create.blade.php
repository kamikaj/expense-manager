@extends('layouts.app')
@section('title', __('Nowa subskrypcja'))
@section('content')
<h1>{{ __('Nowa subskrypcja') }}</h1>
<form method="post" action="{{ route('subscriptions.store') }}" class="card">
    @include('subscriptions._form')
</form>
@endsection