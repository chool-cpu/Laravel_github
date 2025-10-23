<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Dashboard</title>

    <!-- ✅ Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- ✅ Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            color: #212529;
            font-family: 'Poppins', sans-serif;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
        }
        .hero-section {
            background-color: #fff;
            padding: 80px 100px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .hero-section img {
            width: 630px;
            border-radius: 15px;
        }
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
        }
        .hero-text {
            color: #6c757d;
            margin-top: 20px;
            margin-bottom: 30px;
        }
        .shop-btn {
            background-color: black;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
        }
        .shop-btn:hover {
            background-color: #333;
        }
        .stats {
            display: flex;
            margin-top: 50px;
            gap: 50px;
        }
        .stats div {
            text-align: center;
        }
        .stats h3 {
            font-weight: 700;
        }
        .brand-footer {
            background-color: black;
            color: white;
            padding: 20px 0;
            display: flex;
            justify-content: center;
            gap: 60px;
            font-size: 1.5rem;
            font-family: 'Times New Roman', serif;
        }
    </style>
</head>
<body>

    <!-- ✅ Navbar -->
    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container-fluid px-5">
            <a class="navbar-brand" href="#">SHOPSHOPAN.CO</a>
            <div class="collapse navbar-collapse justify-content-center">
                <ul class="navbar-nav mb-2 mb-lg-0 gap-4">
                    <a class="nav-link" href="{{ route('dashboard') }}">Home</a>
                    <li class="nav-item"><a class="nav-link" href="{{ route('shop') }}">Shop</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.create') }}">Add Product</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">New Arrivals</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Brands</a></li>
                </ul>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light">👤</button>
            </div>
        </div>
    </nav>

    <!-- ✅ Hero Section -->
    <section class="hero-section">
        <div>
            <h1 class="hero-title">FIND CLOTHES<br>THAT MATCHES<br>YOUR STYLE</h1>
            <p class="hero-text">Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and cater to your sense of style.</p>
            <a href="#" class="shop-btn">Shop Now</a>

            <div class="stats">
                <div>
                    <h3>200+</h3>
                    <p>International Brands</p>
                </div>
                <div>
                    <h3>2,000+</h3>
                    <p>High-Quality Products</p>
                </div>
                <div>
                    <h3>30,000+</h3>
                    <p>Happy Customers</p>
                </div>
            </div>
        </div>

        <div>
<img src="{{ asset('image/picdash.jpg') }}" alt="Fashion Models">
        </div>
    </section>
        <div class="brand-footer">
            <span>HGHMNDS</span>

        </div>
    <!-- ✅ Footer Section -->
    <footer class="bg-light py-5 mt-5 border-top">
        <div class="container d-flex flex-wrap justify-content-between">
            <div class="col-md-3 mb-3">
                <h4 class="fw-bold">SHOPSHOPAN.CO</h4>
                <p class="text-secondary small">
                    We have clothes that suit your style and which you’re proud to wear. From women to men.
                </p>
            </div>

            <!-- COMPANY -->
            <div class="col-md-2 mb-3">
                <h6 class="fw-bold">COMPANY</h6>
                <ul class="list-unstyled small mt-3">
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">About</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Features</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Works</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Career</a></li>
                </ul>
            </div>

            <!-- HELP -->
            <div class="col-md-2 mb-3">
                <h6 class="fw-bold">HELP</h6>
                <ul class="list-unstyled small mt-3">
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Customer Support</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Delivery Details</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Terms & Conditions</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- FAQ -->
            <div class="col-md-2 mb-3">
                <h6 class="fw-bold">FAQ</h6>
                <ul class="list-unstyled small mt-3">
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Account</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Manage Deliveries</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Orders</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Payments</a></li>
                </ul>
            </div>

            <!-- RESOURCES -->
            <div class="col-md-2 mb-3">
                <h6 class="fw-bold">RESOURCES</h6>
                <ul class="list-unstyled small mt-3">
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Free eBooks</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">Development Tutorial</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">How-to Blog</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none d-block mb-1">YouTube Playlist</a></li>
                </ul>
            </div>
        </div>
    </footer>

</body>
</html>
