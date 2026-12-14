@extends('layouts.app')
@section('title', __('Edycja kategorii'))
@section('content')
<h1>{{ __('Edycja kategorii') }}</h1>
<form method="post" action="{{ route('categories.update', $category) }}" class="card">
    @method('PUT')
    @include('categories._form')
</form>
@endsection