@extends('layouts.app')
@section('route', 'sell')
@section('title', __('Edit animal listing'))
@section('robots', 'noindex,nofollow')
@section('content')
<section class="panel" style="max-width:760px;margin:18px auto">
    <h2>{{ __('Edit animal listing') }} <small dir="ltr">{{ $l->ref }}</small></h2>
    <p>{{ __('Current status') }}: {{ __('s_'.$l->status) }}</p>
    @if($l->images->count())
        <div class="thumbs">@foreach($l->images as $image)<img src="{{ asset('storage/'.$image->path) }}" alt="{{ $l->displayTitle() }}">@endforeach</div>
    @endif
    <form method="post" action="{{ route('my-ads.update', $l->ref) }}" enctype="multipart/form-data" style="display:grid;gap:12px">
        @csrf @method('PUT')
        <label for="title">{{ __('Title (optional)') }}</label>
        <input id="title" name="title" value="{{ old('title', $l->title) }}" maxlength="120">
        <label for="category">{{ __('Animal') }}</label>
        <select id="category" name="category" required>@foreach($cats as $category)<option value="{{ $category->key }}" @selected(old('category', $l->category?->key) === $category->key)>{{ $category->label() }}</option>@endforeach</select>
        <label for="price">{{ __('Price (PKR)') }}</label>
        <input id="price" type="number" name="price" value="{{ old('price', $l->price) }}" min="1" max="100000000" required>
        <label for="city">{{ __('City') }}</label>
        <select id="city" name="city" required>@foreach(config('janwar.cities') as $key => $city)<option value="{{ $key }}" @selected(old('city', $l->city) === $key)>{{ city_name($key) }}</option>@endforeach</select>
        <div class="row2"><input name="breed" value="{{ old('breed', $l->breed) }}" maxlength="60" placeholder="{{ __('Breed') }}"><input name="age" value="{{ old('age', $l->age) }}" maxlength="10" placeholder="{{ __('Age (years)') }}"></div>
        <input name="weight" value="{{ old('weight', $l->weight) }}" maxlength="10" placeholder="{{ __('Approx. weight (kg)') }}">
        <label for="descr">{{ __('Short description') }}</label>
        <textarea id="descr" name="descr" rows="4" maxlength="1000">{{ old('descr', $l->descr) }}</textarea>
        <label for="contact">{{ __('Contact phone') }}</label>
        <input id="contact" name="contact" type="tel" value="{{ old('contact', $l->contact) }}" required>
        <label for="photos">{{ __('Replace photos (optional, up to 4; JPG, PNG or WebP, max 3 MB each)') }}</label>
        <input id="photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
        <label><input type="checkbox" name="consent" value="1" required> {{ __('I allow contact by phone and WhatsApp') }}</label>
        <div class="acts"><a class="btn ghost" href="/my-ads">{{ __('Cancel') }}</a><button type="submit">{{ __('Save changes') }}</button></div>
    </form>
</section>
@endsection
