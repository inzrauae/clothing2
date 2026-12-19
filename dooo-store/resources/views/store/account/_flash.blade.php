@if (session('ok') || session('error'))
<div class="wrap"><p class="acc-flash {{ session('error') ? 'bad' : '' }}" role="status">{{ session('error') ?? session('ok') }}</p></div>
@endif
