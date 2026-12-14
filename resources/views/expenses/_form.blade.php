@csrf
<label for="note">{{ __('Opis') }}</label>
<input id="note" name="note" type="text" maxlength="255"
       value="{{ old('note', $expense->note ?? '') }}" required>
@error('note')<p class="error">{{ $message }}</p>@enderror

<label for="amount">{{ __('Kwota (zł)') }}</label>
<input id="amount" name="amount" type="number" step="0.01" min="0.01" inputmode="decimal"
       value="{{ old('amount', $expense->amount ?? '') }}" required>
@error('amount')<p class="error">{{ $message }}</p>@enderror

<label for="spent_at">{{ __('Data') }}</label>
<input id="spent_at" name="spent_at" type="date" max="{{ now()->toDateString() }}"
       value="{{ old('spent_at', isset($expense) ? $expense->spent_at->toDateString() : now()->toDateString()) }}" required>
@error('spent_at')<p class="error">{{ $message }}</p>@enderror

<label for="category_id">{{ __('Kategoria') }}</label>
<select id="category_id" name="category_id">
    <option value="">{{ __('— brak —') }}</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}"
            @selected(old('category_id', $expense->category_id ?? '') == $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>
@error('category_id')<p class="error">{{ $message }}</p>@enderror

<div class="form-actions">
    <button type="submit">{{ __('Zapisz') }}</button>
    <a href="{{ route('expenses.index') }}">{{ __('Anuluj') }}</a>
</div>