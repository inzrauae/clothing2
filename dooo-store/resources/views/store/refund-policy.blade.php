@extends('layouts.store')

@section('page', 'refund-policy')
@section('title', 'Refund Policy — dooo')
@section('description', 'How returns, exchanges and refunds work at dooo: 7-day returns on unused items, and an exchange or money back for damaged or incorrect items.')

@section('content')
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>Refund Policy</span></nav>
    <h1>Refund <em>Policy</em></h1>
    <p class="lead">Thank you for shopping at dooo. If you are not completely satisfied with your purchase, we are here to help.</p>
  </div>
</section>

<section>
  <div class="wrap legal">
    <p class="legal-date">Last updated: 18 December 2026</p>
    <h2>1. Returns</h2>
    <p>We accept returns within <b>7 days</b> of the date you receive your order. To be eligible, your item must be unworn, unwashed and unaltered, in the same condition that you received it, with its tags and original packaging.</p><p>You are welcome to open and inspect a cash on delivery order before you pay. If something is not right, you can hand it back to the courier without paying.</p>
    <h2>2. How to request a return</h2>
    <p>Message us on WhatsApp, call or email with your order reference, the reason for the return, and a photo if the item is damaged or incorrect. Please contact us before sending anything back, so we can confirm that the item is eligible and tell you where to send it.</p>
    <h2>3. Refunds</h2>
    <p>Once we receive your return and inspect the item, we will tell you whether your refund is approved. Approved refunds are made as follows:</p><ul><li><b>Online payments:</b> to the original payment method.</li><li><b>Cash on delivery:</b> by bank transfer to an account you give us.</li></ul><p>Delivery charges are not refunded, unless the return is due to our error or a defective item.</p>
    <h2>4. Exchanges</h2>
    <p>If you would like a different size, colour or style, contact us within <b>7 days</b> of receiving your order. Exchanges depend on stock. If the item you want is not available, you can choose another design or ask for a refund. If the new item has a different price, we will confirm the difference with you first.</p>
    <h2>5. Damaged, defective or incorrect items</h2>
    <p>If your item arrives damaged or defective, or is not what you ordered, please contact us immediately. We will arrange a replacement or a full refund, including delivery charges, depending on your preference and product availability.</p>
    <h2>6. Non-returnable items</h2>
    <p>Unless they arrive damaged, defective or incorrect, we cannot accept returns of:</p><ul><li>Items that have been worn, washed, altered or damaged after delivery</li><li>Items returned without their tags or original packaging</li><li>Custom-made or personally altered items</li><li>Gift cards</li></ul>
    <h2>7. Return shipping</h2>
    <p>You are responsible for the cost of returning an item, unless the return is due to our error, such as a wrong or defective item. In those cases, we cover the return delivery cost.</p>
    <h2>8. Processing time</h2>
    <p>Refunds and exchanges are processed within <b>7 business days</b> after we receive and approve your returned item. Your bank or payment provider may need extra time to show the refund in your account.</p>
    <h2>9. Cancelling an order</h2>
    <p>You can cancel an order free of charge at any time before it is dispatched. If you have already paid online, we will refund the full amount to your original payment method.</p>
    <h2>10. Contact us</h2>
    <p>If you have any questions about this policy, please contact our customer support team:</p><ul><li>WhatsApp: <a href="{{ wa_link() }}" target="_blank" rel="noopener">{{ setting('whatsapp_display') }}</a></li><li>Phone: <a href="tel:{{ setting('phone') }}">{{ setting('phone_display') }}</a></li><li>Email: <a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></li><li>Address: {{ setting('company') }}, {{ setting('address') }}, Sri Lanka</li></ul>
  </div>
</section>
@endsection
