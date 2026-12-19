@extends('layouts.store')

@section('page', 'account')
@section('title', 'My orders — dooo')
@section('noindex', '1')

@section('content')
@include('store.account._nav')

<section class="acc-body">
  <div class="wrap">
    <div class="acc-stats">
      <div><b>{{ $counts['all'] }}</b><small>{{ Str::plural('Order', $counts['all']) }}</small></div>
      <div><b>{{ $counts['open'] }}</b><small>In progress</small></div>
      <div><b>{{ $customer->phone }}</b><small>Signed in as</small></div>
    </div>

    @forelse ($orders as $order)
      <a class="acc-order" href="{{ route('account.orders.show', $order->ref) }}">
        <div class="acc-order-top">
          <div><span class="acc-ref">{{ $order->ref }}</span><small>{{ $order->created_at->format('j M Y') }}</small></div>
          @include('store.account._status', ['s' => $order->status])
        </div>
        <div class="acc-order-items">
          @foreach ($order->items->take(3) as $item)
            <span>No {{ $item->design_no }} · {{ $item->name }} · Size {{ $item->size }}{{ $item->colour ? ' · '.$item->colour : '' }} × {{ $item->qty }}</span>
          @endforeach
          @if ($order->items->count() > 3)<span class="acc-more">+ {{ $order->items->count() - 3 }} more</span>@endif
        </div>
        <div class="acc-order-foot">
          <span>{{ $order->items_count }} {{ Str::plural('item', $order->items_count) }}</span>
          <b>{{ money($order->total) }}{{ $order->items_tbc ? '+' : '' }}</b>
          <span class="acc-view">View order <svg><use href="#i-arrow"/></svg></span>
        </div>
      </a>
    @empty
      <div class="empty">
        <svg><use href="#i-bag"/></svg>
        <h3>No orders yet</h3>
        <p>Orders you place while signed in will appear here.</p>
        <a class="btn btn-primary" href="{{ route('shop') }}">Shop the collection</a>
      </div>
    @endforelse

    @if ($orders->hasPages())
      <nav class="acc-pages" aria-label="Pages">
        @if ($orders->previousPageUrl())<a class="btn btn-ghost" href="{{ $orders->previousPageUrl() }}">Newer orders</a>@endif
        @if ($orders->nextPageUrl())<a class="btn btn-ghost" href="{{ $orders->nextPageUrl() }}">Older orders</a>@endif
      </nav>
    @endif

    <form class="co-block acc-link" method="post" action="{{ route('account.orders.link') }}">
      @csrf
      <div>
        <h3>Missing an order?</h3>
        <p>If you ordered while signed out, enter its order number to add it here.</p>
      </div>
      <div @class(['field', 'bad' => $errors->has('ref')])>
        <label for="ref">Order number</label>
        <input id="ref" name="ref" value="{{ old('ref') }}" placeholder="e.g. DOAB12CD" autocapitalize="characters" required>
        <span class="err">{{ $errors->first('ref') }}</span>
      </div>
      <button class="btn btn-ghost" type="submit">Add order</button>
    </form>
  </div>
</section>
@endsection
