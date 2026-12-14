@extends('layouts.app')
@section('title', __('Subskrypcje'))
@section('content')
<h1>{{ __('Subskrypcje') }}</h1>
@if (session('status'))<p class="success">{{ session('status') }}</p>@endif
<p><a href="{{ route('subscriptions.create') }}">{{ __('Dodaj subskrypcję') }}</a></p>

<div class="table-wrap">
<table class="table table-stack">
    <thead>
    <tr>
        <th>{{ __('Nazwa') }}</th>
        <th>{{ __('Kategoria') }}</th>
        <th>{{ __('Kwota') }}</th>
        <th>{{ __('Cykl') }}</th>
        <th>{{ __('Następna płatność') }}</th>
        <th>{{ __('Status') }}</th>
        <th>{{ __('Akcje') }}</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($subscriptions as $subscription)
        @php $color = $subscription->category?->color ?? '#6c757d'; @endphp
        <tr style="background: {{ $color }}1f;">
            <td data-label="{{ __('Nazwa') }}" style="box-shadow: inset 5px 0 0 {{ $color }};">{{ $subscription->name }}</td>
            <td data-label="{{ __('Kategoria') }}">{{ $subscription->category?->name ?? '—' }}</td>
            <td data-label="{{ __('Kwota') }}">{{ number_format($subscription->amount, 2, ',', ' ') }} zł</td>
            <td data-label="{{ __('Cykl') }}">{{ $subscription->billing_cycle->label() }}</td>
            <td data-label="{{ __('Następna płatność') }}">{{ $subscription->next_payment_date->format('d.m.Y') }}</td>
            <td data-label="{{ __('Status') }}">{{ $subscription->status->label() }}</td>
            <td data-label="{{ __('Akcje') }}" class="actions">
                <a href="{{ route('subscriptions.edit', $subscription) }}">{{ __('Edytuj') }}</a>
                <form method="post" action="{{ route('subscriptions.destroy', $subscription) }}"
                      class="inline-form" onsubmit="return confirm(@js(__('Usunąć subskrypcję?')))">
                    @csrf @method('DELETE')
                    <button type="submit">{{ __('Usuń') }}</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7">{{ __('Brak subskrypcji.') }}</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $subscriptions->links() }}
@endsection