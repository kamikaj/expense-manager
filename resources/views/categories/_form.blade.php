@csrf
<label for="name">{{ __('Nazwa') }}</label>
<input id="name" name="name" type="text" maxlength="50"
       value="{{ old('name', $category->name ?? '') }}" required>
@error('name')<p class="error">{{ $message }}</p>@enderror

<label for="color">{{ __('Kolor') }}</label>
<input id="color" name="color" type="color"
       value="{{ old('color', $category->color ?? '#1f3a5f') }}">
@error('color')<p class="error">{{ $message }}</p>@enderror

<div class="form-actions">
    <button type="submit">{{ __('Zapisz') }}</button>
    <a href="{{ route('categories.index') }}">{{ __('Anuluj') }}</a>
</div>