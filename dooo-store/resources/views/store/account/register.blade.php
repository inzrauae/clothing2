@extends('layouts.store')

@section('page', 'account')
@section('title', 'Create an account — dooo')
@section('noindex', '1')

@section('content')
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>Create an account</span></nav>
    <h1>Join <em>dooo</em></h1>
    <p class="lead">Track your orders, save your delivery details and check out faster.</p>
  </div>
</section>

<section class="acc-auth">
  <div class="wrap acc-auth-grid">
    <form class="co-block" method="post" action="{{ route('account.register.store') }}" novalidate>
      @csrf
      <div class="hp" aria-hidden="true"><label>Leave this field empty <input name="website" tabindex="-1" autocomplete="off"></label></div>
      <h3>Create your account</h3>
      <p>Use the mobile number you order with, so your orders appear in your account.</p>
      <div class="form-grid">
        <div @class(['field full', 'bad' => $errors->has('name')])>
          <label for="name">Full name <i>*</i></label>
          <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
          <span class="err">{{ $errors->first('name') }}</span>
        </div>
        <div @class(['field', 'bad' => $errors->has('phone')])>
          <label for="phone">Mobile / WhatsApp <i>*</i></label>
          <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone', $prefill['phone']) }}" required autocomplete="tel" placeholder="07X XXX XXXX">
          <span class="err">{{ $errors->first('phone') }}</span>
        </div>
        <div @class(['field', 'bad' => $errors->has('email')])>
          <label for="email">Email (optional)</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email">
          <span class="err">{{ $errors->first('email') }}</span>
        </div>
        <div @class(['field', 'bad' => $errors->has('password')])>
          <label for="password">Password <i>*</i></label>
          <input id="password" name="password" type="password" required autocomplete="new-password" minlength="8">
          <span class="err">{{ $errors->first('password') }}</span>
        </div>
        <div class="field">
          <label for="password_confirmation">Confirm password <i>*</i></label>
          <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        </div>
        <p class="acc-small full" style="margin:-6px 0 0">At least 8 characters, with letters and numbers.</p>
        <div @class(['field full', 'bad' => $errors->has('order_ref')])>
          <label for="order_ref">Ordered with us before? Your order number</label>
          <input id="order_ref" name="order_ref" value="{{ old('order_ref', $prefill['order_ref']) }}" placeholder="e.g. DOAB12CD" autocapitalize="characters">
          <span class="err">{{ $errors->first('order_ref') }}</span>
          <small class="acc-small">Only needed if this number has ordered before. It proves the past orders are yours, so we can add them to your account.</small>
        </div>
      </div>
      <label class="agree"><input type="checkbox" required><span>I agree to dooo's <a href="{{ route('terms') }}" target="_blank">Terms &amp; Conditions</a> and <a href="{{ route('privacy-policy') }}" target="_blank">Privacy Policy</a>.</span></label>
      <button class="btn btn-primary acc-submit" type="submit"><svg><use href="#i-check"/></svg>Create account</button>
    </form>

    <aside class="acc-side">
      <h3>Already have an account?</h3>
      <p>Sign in with your mobile number or email.</p>
      <a class="btn btn-ghost" href="{{ route('account.login') }}">Sign in <svg><use href="#i-arrow"/></svg></a>
    </aside>
  </div>
</section>
@endsection
