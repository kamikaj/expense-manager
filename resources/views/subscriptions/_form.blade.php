@csrf
<label for="name">{{__('Nazwa')}}</label>
<input id="name" name="name" type="text" maxlength="100"
       value="{{ old('name', $subscription->name ?? '') }}" required>
@error('name')<p class="error">{{ $message }}</p>@enderror

<label for="amount">{{__('Kwota (zł)') }}</label>
<input id="amount" name="amount" type="number" step="0.01" min="0.01" inputmode="decimal"
       value="{{ old('amount', $subscription->amount ?? '') }}" required>
@error('amount')<p class="error">{{ $message }}</p>@enderror

<label for="billing_cycle">{{ __('Cykl rozliczeniowy') }}</label>
<select id="billing_cycle" name="billing_cycle" required>
    @foreach ($cycles as $cycle)
        <option value="{{ $cycle->value }}"
            @selected(old('billing_cycle', isset($subscription) ? $subscription->billing_cycle->value : 'monthly') === $cycle->value)>
            {{ $cycle->label() }}
        </option>
    @endforeach
</select>
@error('billing_cycle')<p class="error">{{ $message }}</p>@enderror

<label for="next_payment_date">{{ __('Data następnej płatności') }}</label>
<input id="next_payment_date" name="next_payment_date" type="date"
       value="{{ old('next_payment_date', isset($subscription) ? $subscription->next_payment_date->toDateString() : now()->toDateString()) }}" required>
@error('next_payment_date')<p class="error">{{ $message }}</p>@enderror

<label for="status">{{ __('Status') }}</label>
<select id="status" name="status" required>
    @foreach ($statuses as $status)
        <option value="{{ $status->value }}"
            @selected(old('status', isset($subscription) ? $subscription->status->value : 'active') === $status->value)>
            {{ $status->label() }}
        </option>
    @endforeach
</select>
@error('status')<p class="error">{{ $message }}</p>@enderror

<label for="category_id">{{ __('Kategoria') }}</label>
<select id="category_id" name="category_id">
    <option value="">{{ __('— brak —') }}</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}"
            @selected(old('category_id', $subscription->category_id ?? '') == $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>
@error('category_id')<p class="error">{{ $message }}</p>@enderror

<div class="form-actions">
    <button type="submit">{{ __('Zapisz') }}</button>
    <a href="{{ route('subscriptions.index') }}">{{ __('Anuluj') }}</a>
</div>