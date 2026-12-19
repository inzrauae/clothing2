@extends('layouts.store')

@section('page', 'account')
@section('title', 'Forgot password — dooo')
@section('noindex', '1')

@section('content')
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span><a href="{{ route('account.login') }}">Sign in</a></span><span>Forgot password</span></nav>
    <h1>Forgot your <em>password?</em></h1>
    <p class="lead">Enter the email on your dooo account and we'll send you a link to choose a new one.</p>
  </div>
</section>
@include('store.account._flash')

<section class="acc-auth">
  <div class="wrap acc-auth-grid">
    <form class="co-block" method="post" action="{{ route('account.password.email') }}" novalidate>
      @csrf
      <h3>Reset by email</h3>
      <div class="form-grid">
        <div @class(['field full', 'bad' => $errors->has('email')])>
          <label for="email">Email <i>*</i></label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
          <span class="err">{{ $errors->first('email') }}</span>
        </div>
      </div>
      <button class="btn btn-primary acc-submit" type="submit"><svg><use href="#i-mail"/></svg>Email me a reset link</button>
      <p class="acc-small"><a href="{{ route('account.login') }}">Back to sign in</a></p>
    </form>

    <aside class="acc-side">
      <h3>No email on your account?</h3>
      <p>If you signed up with only your mobile number, message us on WhatsApp from that number and we'll reset your password for you.</p>
      <a class="btn btn-ghost" href="{{ wa_link('Hi dooo, I forgot my account password. My account phone number is ') }}" target="_blank" rel="noopener"><svg><use href="#i-wa"/></svg>Message us on WhatsApp</a>
      <p class="acc-small" style="color:rgba(250,246,238,.7);margin-top:20px">Tip: once you're signed in, add your email under <b>My details</b> so you can reset it yourself next time.</p>
    </aside>
  </div>
</section>
@endsection
