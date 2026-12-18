@extends('layouts.store')

@section('page', 'terms')
@section('title', 'Terms & Conditions — dooo')
@section('description', 'The terms that apply when you use the dooo website and order from us, including pricing, payment, delivery and returns.')

@section('content')
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>Terms &amp; Conditions</span></nav>
    <h1>Terms <em>&amp; Conditions</em></h1>
    <p class="lead">Welcome to dooo. Please read these terms carefully before placing an order.</p>
  </div>
</section>

<section>
  <div class="wrap legal">
    <p class="legal-date">Last updated: 18 December 2026</p>
    <h2>1. About these terms</h2>
    <p>These terms govern your use of our website and your purchases from dooo, a brand of {{ setting('company') }}, {{ setting('address') }}, Sri Lanka. By using our website or placing an order, you agree to them.</p>
    <h2>2. Use of the website</h2>
    <ul><li>You must be at least 18 years old to place an order, or have the permission of a parent or guardian.</li><li>You agree to give accurate and current contact and delivery information.</li><li>You may not use our website for any unlawful or unauthorised purpose.</li></ul>
    <h2>3. Product information and pricing</h2>
    <ul><li>We aim to describe and photograph our products accurately. Colours may look slightly different on your screen, and measurements may vary slightly.</li><li>Prices are in Sri Lankan Rupees (LKR). Larger sizes may have a different price, which is shown when you choose your size.</li><li>Prices and promotions may change without notice, but a change will not affect an order we have already confirmed.</li><li>Where an item has no price shown, we will confirm the price with you before accepting your order.</li></ul>
    <h2>4. Orders</h2>
    <ul><li>Placing an order on our website is an offer to buy the selected products. The order is accepted when our team confirms it with you, usually on WhatsApp or by phone.</li><li>We may refuse or cancel an order, for example if an item is out of stock, there is an error in the price or description, or we suspect fraud. If you have already paid, we will refund you in full.</li></ul>
    <h2>5. Payment</h2>
    <ul><li>You can pay by cash on delivery, or by any online payment method offered at checkout.</li><li>For cash on delivery, you may open and inspect your order before paying the courier.</li><li>Online payments are handled securely by our payment processor, PayHere. We do not store or have access to your full card details.</li><li>The total includes the price of your items and any delivery charge, which we confirm before dispatch.</li></ul>
    <h2>6. Shipping and delivery</h2>
    <ul><li>We deliver to addresses across Sri Lanka.</li><li>We will give you an estimated delivery time when we confirm your order. Delivery times are estimates and may vary with your location, courier, weather and public holidays.</li><li>Please make sure that someone is available to receive the order at the address and phone number you give us.</li></ul>
    <h2>7. Returns and refunds</h2>
    <p>Returns, exchanges and refunds are covered by our <a href="{{ route('refund-policy') }}">Refund Policy</a>.</p>
    <h2>8. Privacy</h2>
    <p>Our <a href="{{ route('privacy-policy') }}">Privacy Policy</a> explains how we handle your personal information.</p>
    <h2>9. Intellectual property</h2>
    <p>All content on our website, including text, images, logos and graphics, belongs to dooo or its licensors and is protected by intellectual property rights. You may not use, reproduce, distribute or modify it without our prior written consent.</p>
    <h2>10. Limitation of liability</h2>
    <p>To the extent permitted by law, dooo, its directors, employees and affiliates are not liable for indirect, incidental or consequential losses arising from your use of our website or products. Nothing in these terms limits your rights under our Refund Policy or under Sri Lankan consumer protection law.</p>
    <h2>11. Governing law</h2>
    <p>These terms are governed by the laws of Sri Lanka.</p>
    <h2>12. Changes to these terms</h2>
    <p>We may update these terms from time to time. The version published on this page when you place your order applies to that order.</p>
    <h2>13. Contact us</h2>
    <p>If you have any questions about these terms, please contact us:</p><ul><li>WhatsApp: <a href="{{ wa_link() }}" target="_blank" rel="noopener">{{ setting('whatsapp_display') }}</a></li><li>Phone: <a href="tel:{{ setting('phone') }}">{{ setting('phone_display') }}</a></li><li>Email: <a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></li><li>Address: {{ setting('company') }}, {{ setting('address') }}, Sri Lanka</li></ul>
  </div>
</section>
@endsection
