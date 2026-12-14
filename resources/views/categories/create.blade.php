@extends('layouts.app')
@section('title', __('Nowa kategoria'))
@section('content')
<h1>{{ __('Nowa kategoria') }}</h1>
<form method="post" action="{{ route('categories.store') }}" class="card">
    @include('categories._form')
</form>
@endsection