@extends('layouts.store')

@section('page', 'account')
@section('title', 'Order '.$order->ref.' — dooo')
@section('noindex', '1')

@php
  $steps = ['pending' => 'Placed', 'confirmed' => 'Confirmed', 'processing' => 'Packing', 'shipped' => 'Shipped', 'delivered' => 'Delivered'];
  $keys = array_keys($steps);
  $at = array_search($order->status, $keys, true);
  $stopped = in_array($order->status, ['cancelled', 'returned'], true);
@endphp

@section('content')
@include('store.account._nav')

<section class="acc-body">
  <div class="wrap">
    <a class="continue" href="{{ route('account.index') }}" style="margin:0 0 22px"><svg><use href="#i-arrow"/></svg>All orders</a>

    <div class="acc-order-head">
      <div>
        <span class="eyebrow">Order</span>
        <h2>{{ $order->ref }}</h2>
        <small>Placed {{ $order->created_at->format('j M Y, g:i A') }}</small>
      </div>
      @include('store.account._status', ['s' => $order->status])
    </div>

    @if ($stopped)
      <p class="acc-flash bad">This order was {{ strtolower($order->status_label) }}.</p>
    @else
      <ol class="acc-track" aria-label="Order progress">
        @foreach ($steps as $k => $label)
          <li @class(['done' => $loop->index <= $at, 'now' => $loop->index === $at])><i></i><span>{{ $label }}</span></li>
        @endforeach
      </ol>
    @endif

    @if ($order->tracking_no)
      <p class="acc-tracking"><svg><use href="#i-truck"/></svg>Courier tracking number: <b>{{ $order->tracking_no }}</b></p>
    @endif

    <div class="cart-grid">
      <div>
        <div class="co-block">
          <h3>Items</h3>
          @foreach ($order->items as $item)
            <div class="acc-item">
              @php $img = $item->product?->image_url; @endphp
              @if ($img)<img src="{{ $img }}" alt="" loading="lazy">@else<span class="acc-noimg">No {{ $item->design_no }}</span>@endif
              <div>
                <b>@if ($item->product?->is_active)<a href="{{ url('product') }}?id={{ $item->design_no }}">{{ $item->name }}</a>@else{{ $item->name }}@endif</b>
                <small>Design No {{ $item->design_no }} · Size {{ $item->size }}{{ $item->colour ? ' · '.$item->colour : '' }} · Qty {{ $item->qty }}</small>
              </div>
              <span class="lt">{{ $item->line_total === null ? 'TBC' : money($item->line_total) }}</span>
            </div>
          @endforeach
        </div>

        <div class="co-block">
          <h3>Delivery to</h3>
          <p class="acc-address">{{ $order->name }}<br>{{ $order->address }}<br>{{ $order->city }}, {{ $order->district }}<br>{{ $order->phone }}{{ $order->alt_phone ? ' / '.$order->alt_phone : '' }}</p>
          @if ($order->notes)<p class="acc-small">Notes: {{ $order->notes }}</p>@endif
        </div>
      </div>

      <aside class="summary">
        <h3>Summary</h3>
        <div class="sum-row"><span>Subtotal</span><b>{{ money($order->subtotal) }}</b></div>
        @if ($order->items_tbc)<div class="sum-row"><span>Priced on confirmation</span><b>{{ $order->items_tbc }} {{ Str::plural('item', $order->items_tbc) }}</b></div>@endif
        <div class="sum-row"><span>Delivery</span><b>{{ $order->delivery_fee ? money($order->delivery_fee) : 'Confirmed with your order' }}</b></div>
        @if ($order->discount)<div class="sum-row"><span>Discount</span><b>− {{ money($order->discount) }}</b></div>@endif
        <div class="sum-total"><span>Total</span><b>{{ money($order->total) }}{{ $order->items_tbc ? '+' : '' }}</b></div>
        <div class="sum-row"><span>Payment</span><b>{{ $order->payment_method === 'cod' ? 'Cash on delivery' : strtoupper($order->payment_method) }} · {{ $order->payment_label }}</b></div>

        <a class="btn btn-primary acc-submit" href="{{ wa_link('Hi dooo, I have a question about my order '.$order->ref.'.') }}" target="_blank" rel="noopener"><svg><use href="#i-wa"/></svg>Ask about this order</a>

        @if ($order->canBeCancelledByCustomer())
          <details class="acc-cancel">
            <summary>Cancel this order</summary>
            <form method="post" action="{{ route('account.orders.cancel', $order->ref) }}">
              @csrf
              <div class="field"><label for="reason">Reason (optional)</label><textarea id="reason" name="reason" maxlength="300" rows="3"></textarea></div>
              <button class="btn btn-ghost" type="submit">Yes, cancel order {{ $order->ref }}</button>
            </form>
          </details>
        @endif
      </aside>
    </div>
  </div>
</section>
@endsection
