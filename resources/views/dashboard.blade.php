@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1>{{ __('Dashboard') }} — {{ now()->translatedFormat('F Y') }}</h1>

@php
    $diff = $monthTotal - $prevMonthTotal;
@endphp

<div class="split-layout">
    <div class="tiles">
        <div class="card">
            <h3>{{ __('Wydatki w tym miesiącu') }}</h3>
            <p><strong>{{ number_format($monthTotal, 2, ',', ' ') }} zł</strong></p>
            <small>
                {{ __('Poprzedni miesiąc') }}: {{ number_format($prevMonthTotal, 2, ',', ' ') }} zł
                ({{ $diff >= 0 ? '+' : '−' }}{{ number_format(abs($diff), 2, ',', ' ') }} zł)
            </small>
        </div>
        <div class="card">
            <h3>{{ __('Subskrypcje (koszt miesięczny)') }}</h3>
            <p><strong>{{ number_format($subscriptionsMonthly, 2, ',', ' ') }} zł</strong></p>
            <small>{{ __('Aktywnych: :count, rocznie ok. :amount zł', [
                'count' => $activeSubscriptions->count(),
                'amount' => number_format($subscriptionsMonthly * 12, 2, ',', ' '),
            ]) }}</small>
        </div>
    </div>

    <section class="split-right">
        @include('partials.monthly-chart', [
            'id' => 'dashboardChart',
            'labels' => $chartLabels,
            'values' => $chartValues,
            'title' => __('Wydatki w bieżącym miesiącu') . ' (' . now()->translatedFormat('F Y') . ')',
        ])
    </section>
</div>

<h2>{{ __('Wydatki wg kategorii') }}</h2>
@forelse ($byCategory as $row)
    @php
        $percent = $monthTotal > 0 ? round($row->total / $monthTotal * 100) : 0;
        $color = $row->category->color ?? '#6c757d';
    @endphp
    <div class="cat-row">
        <div>{{ $row->category->name ?? __('Bez kategorii') }} — {{ number_format($row->total, 2, ',', ' ') }} zł ({{ $percent }}%)</div>
        <div class="cat-bar">
            <div style="background:{{ $color }};width:{{ $percent }}%;height:12px;border-radius:4px"></div>
        </div>
    </div>
@empty
    <p>{{ __('Brak wydatków w tym miesiącu.') }}</p>
@endforelse

<h2>{{ __('Nadchodzące płatności (14 dni)') }}</h2>
@forelse ($upcoming as $subscription)
    <p>
        {{ $subscription->next_payment_date->format('d.m.Y') }} —
        {{ $subscription->name }},
        {{ number_format($subscription->amount, 2, ',', ' ') }} zł
    </p>
@empty
    <p>{{ __('Brak płatności w najbliższych dniach.') }}</p>
@endforelse

<h2>{{ __('Ostatnie wydatki') }}</h2>
@forelse ($recent as $expense)
    <p>
        {{ $expense->spent_at->format('d.m.Y') }} —
        {{ $expense->note ?? __('Bez opisu') }}
        ({{ $expense->category->name ?? __('Bez kategorii') }}):
        {{ number_format($expense->amount, 2, ',', ' ') }} zł
    </p>
@empty
    <p>{{ __('Brak wydatków.') }}</p>
@endforelse
@endsection