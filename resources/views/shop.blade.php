<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">SHOPSHOPAN.CO</a>

        <div class="collapse navbar-collapse justify-content-center">
            <ul class="navbar-nav mb-2 mb-lg-0 gap-4">
                <a class="nav-link" href="{{ route('dashboard') }}">Home</a>
                <li class="nav-item"><a class="nav-link active" href="{{ route('shop') }}">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.create') }}">Add Product</a></li>
                <li class="nav-item"><a class="nav-link" href="#">New Arrivals</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Brands</a></li>
            </ul>
        </div>

        <!-- 🛒 CART ICON (with item count) -->
        <div>
            <a href="{{ route('cart.index') }}" class="btn position-relative">
                <!-- Bootstrap Cart Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-cart3" viewBox="0 0 16 16">
                    <path d="M0 1.5A.5.5 0 0 1 .5 1h1a.5.5 0 0 1 .485.379L2.89 5H14.5a.5.5 0 0 1 .49.598l-1.5 7A.5.5 0 0 1 13 13H4a.5.5 0 0 1-.491-.408L1.01 2H.5a.5.5 0 0 1-.5-.5zM4.415 6l1.25 5h7.67l1.2-5H4.415zM6 14a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm5 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
                </svg>

                @php
                    $cart = session('cart', []);
                    $cartCount = array_sum(array_column($cart, 'quantity'));
                @endphp

                @if ($cartCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="container mt-5">
    <h2 class="fw-bold mb-4">Our Products</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($products->count() > 0)
        <div class="row">
            @foreach ($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm h-100 border-0">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 class="card-img-top" 
                                 alt="{{ $product->name }}" 
                                 style="height: 250px; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/300x250?text=No+Image" 
                                 class="card-img-top" 
                                 alt="No Image" 
                                 style="height: 250px; object-fit: cover;">
                        @endif

                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="text-muted mb-1">{{ $product->category }}</p>
                            <p class="fw-bold mb-3">₱{{ number_format($product->price, 2) }}</p>

                            <!-- 🛒 Add to Cart Button -->
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-dark w-100 mt-2">🛒 Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">No products found. Try a different keyword.</p>
    @endif
</div>

</body>
</html>
