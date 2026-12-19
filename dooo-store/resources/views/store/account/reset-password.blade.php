@extends('layouts.store')

@section('page', 'account')
@section('title', 'Choose a new password — dooo')
@section('noindex', '1')

@section('content')
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>New password</span></nav>
    <h1>Choose a new <em>password</em></h1>
  </div>
</section>

<section class="acc-auth">
  <div class="wrap" style="max-width:640px">
    <form class="co-block" method="post" action="{{ route('account.password.store') }}" novalidate>
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      @if ($errors->has('email'))
        <p class="acc-flash bad" style="margin:0 0 20px">{{ $errors->first('email') }} <a href="{{ route('account.password.request') }}">Send a new link</a></p>
      @endif
      <div class="form-grid">
        <div class="field full">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email" readonly>
        </div>
        <div @class(['field full', 'bad' => $errors->has('password')])>
          <label for="password">New password <i>*</i></label>
          <input id="password" name="password" type="password" required autocomplete="new-password" minlength="8" autofocus>
          <span class="err">{{ $errors->first('password') }}</span>
        </div>
        <div class="field full">
          <label for="password_confirmation">Confirm new password <i>*</i></label>
          <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        </div>
      </div>
      <p class="acc-small">At least 8 characters, with letters and numbers.</p>
      <button class="btn btn-primary acc-submit" type="submit"><svg><use href="#i-lock"/></svg>Save new password</button>
    </form>
  </div>
</section>
@endsection
