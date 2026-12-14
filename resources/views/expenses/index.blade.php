@extends('layouts.app')
@section('title', __('Wydatki'))
@section('content')
<h1>{{ __('Wydatki') }}</h1>
@if (session('status'))<p class="success">{{ session('status') }}</p>@endif
<p><a href="{{ route('expenses.create') }}">{{ __('Dodaj wydatek') }}</a></p>

<div class="table-wrap">
<table class="table table-stack">
    <thead>
    <tr>
        <th>{{ __('Data') }}</th>
        <th>{{ __('Opis') }}</th>
        <th>{{ __('Kategoria') }}</th>
        <th>{{ __('Kwota') }}</th>
        <th>{{ __('Akcje') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($expenses as $expense)
        @php $color = $expense->category?->color ?? '#6c757d'; @endphp
        <tr style="background: {{ $color }}1f;">
            <td data-label="{{ __('Data') }}" style="box-shadow: inset 5px 0 0 {{ $color }};">{{ $expense->spent_at->format('d.m.Y') }}</td>
            <td data-label="{{ __('Opis') }}">{{ $expense->note }}</td>
            <td data-label="{{ __('Kategoria') }}">{{ $expense->category?->name ?? '—' }}</td>
            <td data-label="{{ __('Kwota') }}">{{ number_format($expense->amount, 2, ',', ' ') }} zł</td>
            <td data-label="{{ __('Akcje') }}" class="actions">
                <a href="{{ route('expenses.edit', $expense) }}">{{ __('Edytuj') }}</a>
                <form method="post" action="{{ route('expenses.destroy', $expense) }}"
                      class="inline-form" onsubmit="return confirm(@js(__('Usunąć wydatek?')))">
                    @csrf @method('DELETE')
                    <button type="submit">{{ __('Usuń') }}</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">{{ __('Brak wydatków.') }}</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $expenses->links() }}
@endsection