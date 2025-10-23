@php
    $cartCount = session('cart') ? count(session('cart')) : 0;
@endphp

<a href="{{ route('cart.index') }}" class="btn btn-light position-relative">
    🛒
    @if($cartCount > 0)
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            {{ $cartCount }}
        </span>
    @endif
</a>
