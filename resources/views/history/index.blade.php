@extends('layouts.app')
@section('title', __('Historia'))
@section('content')
<h1>{{ __('Historia') }} {{ $year }}</h1>

<form method="get" action="{{ route('history.index') }}">
    <label for="year">{{ __('Rok') }}</label>
    <select id="year" name="year" onchange="this.form.submit()">
        @forelse ($years as $y)
            <option value="{{ $y }}" @selected($y == $year)>{{ $y }}</option>
        @empty
            <option value="{{ $year }}">{{ $year }}</option>
        @endforelse
    </select>
    <a href="{{ route('history.export', ['year' => $year]) }}">{{ __('Pobierz CSV') }}</a>
</form>

<div class="table-wrap">
    <table class="table">
        <thead>
        <tr><th>{{ __('Miesiąc') }}</th><th>{{ __('Liczba wydatków') }}</th><th>{{ __('Suma') }}</th></tr>
        </thead>
        <tbody>
        @foreach (range(1, 12) as $m)
            @php $row = $monthly->get($m); @endphp
            <tr>
                <td>{{ \Carbon\Carbon::create($year, $m, 1)->translatedFormat('F') }}</td>
                <td>{{ $row->cnt ?? 0 }}</td>
                <td>{{ number_format($row->total ?? 0, 2, ',', ' ') }} zł</td>
            </tr>
        @endforeach
        <tr>
            <th>{{ __('Suma') }}</th>
            <th>{{ $yearCount }}</th>
            <th>{{ number_format($yearTotal, 2, ',', ' ') }} zł</th>
        </tr>
        </tbody>
    </table>
</div>

<div class="split-layout">
    <section class="split-left">
        <h2>{{ __('Wydatki wg kategorii') }}</h2>
        @forelse ($byCategory as $row)
            @php
                $percent = $yearTotal > 0 ? round($row->total / $yearTotal * 100) : 0;
                $color = $row->category->color ?? '#6c757d';
            @endphp
            <div class="cat-row">
                <div>{{ $row->category->name ?? __('Bez kategorii') }} — {{ number_format($row->total, 2, ',', ' ') }} zł ({{ $percent }}%)</div>
                <div class="cat-bar">
                    <div style="background:{{ $color }};width:{{ $percent }}%;height:12px;border-radius:4px"></div>
                </div>
            </div>
        @empty
            <p>{{ __('Brak wydatków w tym roku.') }}</p>
        @endforelse
    </section>

    <section class="split-right">
        @include('partials.monthly-chart', [
            'id' => 'historyChart',
            'labels' => $chartLabels,
            'values' => $chartValues,
            'title' => __('Wydatki miesięczne w roku') . ' ' . $year,
        ])
    </section>
</div>
@endsection