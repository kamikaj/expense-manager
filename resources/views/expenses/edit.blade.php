@extends('layouts.app')
@section('title', __('Edycja wydatku'))
@section('content')
<h1>{{ __('Edycja wydatku') }}</h1>
<form method="post" action="{{ route('expenses.update', $expense) }}" class="card">
    @method('PUT')
    @include('expenses._form')
</form>
@endsection