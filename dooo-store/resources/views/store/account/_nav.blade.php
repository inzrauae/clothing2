{{-- Account section header: greeting, tabs and sign-out --}}
<section class="page-hero acc-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>My Account</span></nav>
    <h1>Hello, <em>{{ Str::before($customer->name, ' ') }}</em></h1>
    <nav class="acc-tabs" aria-label="Account">
      <a href="{{ route('account.index') }}" @class(['on' => request()->routeIs('account.index', 'account.orders.*')])>My orders</a>
      <a href="{{ route('account.profile') }}" @class(['on' => request()->routeIs('account.profile')])>My details</a>
      <form method="post" action="{{ route('account.logout') }}">@csrf<button type="submit">Sign out</button></form>
    </nav>
  </div>
</section>
@include('store.account._flash')
