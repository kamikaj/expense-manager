@extends('layouts.app')
@section('title', __('Edycja subskrypcji'))
@section('content')
<h1>{{ __('Edycja subskrypcji') }}</h1>
<form method="post" action="{{ route('subscriptions.update', $subscription) }}" class="card">
    @method('PUT')
    @include('subscriptions._form')
</form>
@endsection