@extends('layouts.app')
@section('title', __('Kategorie'))
@section('content')
<h1>{{ __('Kategorie') }}</h1>
@if (session('status'))<p class="success">{{ session('status') }}</p>@endif
<p><a href="{{ route('categories.create') }}">{{ __('Dodaj kategorię') }}</a></p>

<div class="table-wrap">
<table class="table">
    <thead>
    <tr>
        <th>{{ __('Kolor') }}</th>
        <th>{{ __('Nazwa') }}</th>
        <th>{{ __('Akcje') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($categories as $category)
        <tr>
            <td><span class="swatch" style="background: {{ $category->color }}"></span></td>
            <td>{{ $category->name }}</td>
            <td class="actions">
                <a href="{{ route('categories.edit', $category) }}">{{ __('Edytuj') }}</a>
                <form method="post" action="{{ route('categories.destroy', $category) }}"
                      class="inline-form" onsubmit="return confirm(@js(__('Usunąć kategorię?')))">
                    @csrf @method('DELETE')
                    <button type="submit">{{ __('Usuń') }}</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3">{{ __('Brak kategorii.') }}</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $categories->links() }}
@endsection