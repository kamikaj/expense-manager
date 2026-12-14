@extends('layouts.app')
@section('title', __('Nowy wydatek'))
@section('content')
<h1>{{__('Nowy wydatek')}}</h1>
<form method="post" action="{{ route('expenses.store') }}" class="card">
    @include('expenses._form')
</form>
@endsection