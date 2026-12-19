@extends('layouts.store')

@section('page', 'account')
@section('title', 'Sign in — dooo')
@section('noindex', '1')

@section('content')
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>Sign in</span></nav>
    <h1>Welcome <em>back</em></h1>
    <p class="lead">Sign in to track your orders and check out faster.</p>
  </div>
</section>
@include('store.account._flash')

<section class="acc-auth">
  <div class="wrap acc-auth-grid">
    <form class="co-block" method="post" action="{{ route('account.login.attempt') }}" novalidate>
      @csrf
      <h3>Sign in</h3>
      <div class="form-grid">
        <div @class(['field full', 'bad' => $errors->has('login')])>
          <label for="login">Mobile number or email <i>*</i></label>
          <input id="login" name="login" value="{{ old('login') }}" required autocomplete="username" placeholder="07X XXX XXXX" autofocus>
          <span class="err">{{ $errors->first('login') }}</span>
        </div>
        <div @class(['field full', 'bad' => $errors->has('password')])>
          <label for="password">Password <i>*</i></label>
          <input id="password" name="password" type="password" required autocomplete="current-password">
          <span class="err">{{ $errors->first('password') }}</span>
        </div>
      </div>
      <label class="agree"><input type="checkbox" name="remember" value="1" checked><span>Keep me signed in on this device</span></label>
      <button class="btn btn-primary acc-submit" type="submit"><svg><use href="#i-lock"/></svg>Sign in</button>
      <p class="acc-small"><a href="{{ route('account.password.request') }}">Forgot your password?</a></p>
    </form>

    <aside class="acc-side">
      <h3>New to dooo?</h3>
      <p>Create an account in a minute. No card needed. You still pay on delivery.</p>
      <ul class="acc-perks">
        <li><svg><use href="#i-box"/></svg>See every order and its delivery status</li>
        <li><svg><use href="#i-truck"/></svg>Track your parcel with the courier number</li>
        <li><svg><use href="#i-check"/></svg>Your details filled in at checkout</li>
        <li><svg><use href="#i-swap"/></svg>Cancel an order before we confirm it</li>
      </ul>
      <a class="btn btn-ghost" href="{{ route('account.register') }}">Create an account <svg><use href="#i-arrow"/></svg></a>
    </aside>
  </div>
</section>
@endsection
