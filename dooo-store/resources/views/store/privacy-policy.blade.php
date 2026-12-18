@extends('layouts.store')

@section('page', 'privacy-policy')
@section('title', 'Privacy Policy — dooo')
@section('description', 'How dooo collects, uses, shares and protects your personal information when you visit our website or place an order.')

@section('content')
<section class="page-hero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>Privacy Policy</span></nav>
    <h1>Privacy <em>Policy</em></h1>
    <p class="lead">We are committed to protecting the privacy and security of our customers’ personal information.</p>
  </div>
</section>

<section>
  <div class="wrap legal">
    <p class="legal-date">Last updated: 18 December 2026</p>
    <h2>1. About this policy</h2>
    <p>This policy explains how dooo, a brand of {{ setting('company') }}, collects, uses and safeguards your information when you visit our website or make a purchase. By using our website, you agree to the practices described here.</p>
    <h2>2. Information we collect</h2>
    <ul><li><b>Order details:</b> your name, phone numbers, delivery address, city, district, order notes and the items you order.</li><li><b>Messages:</b> your name, phone number, order reference and anything you write when you contact us through the website, WhatsApp, phone, email or social media.</li><li><b>Payment information:</b> if you pay online, your card or bank details are entered with and handled by our payment processor, PayHere. We receive confirmation of the payment, but we do not receive or store your full card details.</li><li><b>Technical information:</b> your IP address, browser type and device information, which may be recorded automatically when you use the website.</li></ul>
    <h2>3. How we use your information</h2>
    <ul><li>To confirm, process and deliver your orders</li><li>To contact you about your purchases and answer your questions</li><li>To handle returns, exchanges and refunds</li><li>To improve our website, products and services</li><li>To detect and prevent fraud, spam and misuse of our website</li><li>To keep the business records required by law</li></ul>
    <h2>4. Sharing your information</h2>
    <p>We do not sell or trade your personal information. We share it only when needed:</p><ul><li><b>Delivery companies</b> receive your name, phone number, address and order details so they can deliver your order.</li><li><b>Payment processors and banks</b> process online payments and refunds.</li><li><b>Service providers</b> help us run our website and communicate with you. These include our hosting provider, WhatsApp, which is used to confirm orders, and Google Fonts, which supplies the website’s lettering and receives your IP address.</li><li><b>Authorities</b> may receive information where the law or a valid legal request requires it.</li></ul>
    <h2>5. Cookies and browser storage</h2>
    <p>We use essential cookies and your browser’s local storage to keep the website working. They remember your bag, wishlist, recent orders and the delivery details you entered, so you do not have to type them again. These details stay on your device until you clear them.</p><p>You can clear or block cookies and stored data in your browser settings, but your bag and checkout may then not work properly. If you use a shared device, please clear your browser data after ordering.</p>
    <h2>6. Data security</h2>
    <p>We use reasonable technical and organisational measures to protect your information from unauthorised access, alteration, disclosure or destruction. However, no method of transmission or storage is 100% secure, and we cannot guarantee absolute security.</p><p>We will never ask you for your bank PIN or OTP by phone, message or email.</p>
    <h2>7. How long we keep it</h2>
    <p>We keep order and contact information for as long as we need it to serve you, resolve disputes and meet our legal and accounting obligations.</p>
    <h2>8. Your choices</h2>
    <p>You may ask us for a copy of the personal information we hold about you, or ask us to correct or delete it. We will do so unless we are required by law to keep it.</p>
    <h2>9. Changes to this policy</h2>
    <p>We may update this policy from time to time. Changes are posted on this page with a new “last updated” date.</p>
    <h2>10. Contact us</h2>
    <p>If you have any questions or requests about your personal information, please contact us:</p><ul><li>WhatsApp: <a href="{{ wa_link() }}" target="_blank" rel="noopener">{{ setting('whatsapp_display') }}</a></li><li>Phone: <a href="tel:{{ setting('phone') }}">{{ setting('phone_display') }}</a></li><li>Email: <a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></li><li>Address: {{ setting('company') }}, {{ setting('address') }}, Sri Lanka</li></ul>
  </div>
</section>
@endsection
