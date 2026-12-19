@extends('layouts.store')

@section('page', 'account')
@section('title', 'My details — dooo')
@section('noindex', '1')

@section('content')
@include('store.account._nav')

<section class="acc-body">
  <div class="wrap acc-auth-grid">
    <form class="co-block" method="post" action="{{ route('account.profile.update') }}" novalidate>
      @csrf @method('PUT')
      <h3>My details</h3>
      <p>Your saved delivery details are filled in for you at checkout.</p>
      <div class="form-grid">
        <div @class(['field full', 'bad' => $errors->has('name')])>
          <label for="name">Full name <i>*</i></label>
          <input id="name" name="name" value="{{ old('name', $customer->name) }}" required autocomplete="name">
          <span class="err">{{ $errors->first('name') }}</span>
        </div>
        <div class="field">
          <label>Mobile / WhatsApp</label>
          <input value="{{ $customer->phone }}" disabled>
          <small class="acc-small">To change your number, message us on WhatsApp.</small>
        </div>
        <div @class(['field', 'bad' => $errors->has('alt_phone')])>
          <label for="alt_phone">Alternative phone</label>
          <input id="alt_phone" name="alt_phone" type="tel" value="{{ old('alt_phone', $customer->alt_phone) }}">
          <span class="err">{{ $errors->first('alt_phone') }}</span>
        </div>
        <div @class(['field full', 'bad' => $errors->has('email')])>
          <label for="email">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email', $customer->email) }}" autocomplete="email">
          <span class="err">{{ $errors->first('email') }}</span>
          <small class="acc-small">{{ $customer->email ? 'Used to reset your password if you forget it.' : 'Add your email so you can reset your password yourself if you forget it.' }}</small>
        </div>
        <div @class(['field full', 'bad' => $errors->has('address')])>
          <label for="address">Street address</label>
          <input id="address" name="address" value="{{ old('address', $customer->address) }}" autocomplete="street-address">
          <span class="err">{{ $errors->first('address') }}</span>
        </div>
        <div @class(['field', 'bad' => $errors->has('city')])>
          <label for="city">City / Town</label>
          <input id="city" name="city" value="{{ old('city', $customer->city) }}" autocomplete="address-level2">
          <span class="err">{{ $errors->first('city') }}</span>
        </div>
        <div @class(['field', 'bad' => $errors->has('district')])>
          <label for="district">District</label>
          <select id="district" name="district"><option value="">Select district</option>@foreach (config('store.districts') as $d)<option @selected(old('district', $customer->district) === $d)>{{ $d }}</option>@endforeach</select>
          <span class="err">{{ $errors->first('district') }}</span>
        </div>
      </div>
      <button class="btn btn-primary acc-submit" type="submit"><svg><use href="#i-check"/></svg>Save details</button>
    </form>

    <form class="co-block" method="post" action="{{ route('account.password.update') }}" novalidate>
      @csrf @method('PUT')
      <h3>Change password</h3>
      <div class="form-grid">
        <div @class(['field full', 'bad' => $errors->has('current_password')])>
          <label for="current_password">Current password <i>*</i></label>
          <input id="current_password" name="current_password" type="password" required autocomplete="current-password">
          <span class="err">{{ $errors->first('current_password') }}</span>
        </div>
        <div @class(['field full', 'bad' => $errors->has('password')])>
          <label for="password">New password <i>*</i></label>
          <input id="password" name="password" type="password" required autocomplete="new-password" minlength="8">
          <span class="err">{{ $errors->first('password') }}</span>
        </div>
        <div class="field full">
          <label for="password_confirmation">Confirm new password <i>*</i></label>
          <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        </div>
      </div>
      <button class="btn btn-ghost acc-submit" type="submit"><svg><use href="#i-lock"/></svg>Change password</button>
    </form>
  </div>
</section>
@endsection
