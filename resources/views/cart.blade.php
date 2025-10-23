<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="fw-bold mb-4">🛒 Your Shopping Cart</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($cart && count($cart) > 0)
        <table class="table table-bordered bg-white align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($cart as $id => $item)
                    @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                    <tr>
                        <td width="100">
                            <img src="{{ asset('storage/' . $item['image']) }}" 
                                 alt="{{ $item['name'] }}" 
                                 width="80" class="rounded">
                        </td>
                        <td>{{ $item['name'] }}</td>
                        <td>₱{{ number_format($item['price'], 2) }}</td>
                        <td width="130">
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control me-2">
                                <button type="submit" class="btn btn-sm btn-success">✔</button>
                            </form>
                        </td>
                        <td>₱{{ number_format($subtotal, 2) }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-danger">🗑 Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr class="fw-bold">
                    <td colspan="4" class="text-end">Total:</td>
                    <td colspan="2">₱{{ number_format($total, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="text-end">
            <a href="{{ route('shop') }}" class="btn btn-outline-dark">← Continue Shopping</a>
            <button class="btn btn-dark">Proceed to Checkout</button>
        </div>
    @else
        <p class="text-muted">Your cart is empty. <a href="{{ route('shop') }}">Shop now!</a></p>
    @endif
</div>

</body>
</html>
