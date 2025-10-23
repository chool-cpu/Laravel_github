<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cart & Checkout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-5">

  <h2 class="fw-bold mb-4">🛒 Your Cart</h2>
  <a href="{{ route('shop') }}" class="btn btn-outline-dark mb-3">← Continue Shopping</a>

  {{-- ✅ Flash message --}}
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  {{-- ✅ Check cart existence --}}
  @if(isset($cart) && count($cart) > 0)

    <div class="row">
      <!-- 🛍 CART TABLE -->
      <div class="col-md-7">
        <table class="table table-bordered">
          <thead class="table-dark text-center">
            <tr>
              <th>Image</th>
              <th>Name</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Total</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @php $grandTotal = 0; @endphp

            @foreach($cart as $id => $item)
              @php $total = $item['price'] * $item['quantity']; $grandTotal += $total; @endphp
              <tr class="align-middle text-center">
                <td>
                  @if (!empty($item['image']))
                    <img src="{{ asset('storage/' . $item['image']) }}" width="80" class="rounded">
                  @else
                    <img src="https://via.placeholder.com/80x80?text=No+Image" class="rounded">
                  @endif
                </td>
                <td>{{ $item['name'] }}</td>
                <td>₱{{ number_format($item['price'], 2) }}</td>
                <td>
                  <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex justify-content-center">
                    @csrf
                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm me-2" style="width: 80px;">
                    <button class="btn btn-sm btn-success">Update</button>
                  </form>
                </td>
                <td>₱{{ number_format($total, 2) }}</td>
                <td>
                  <form action="{{ route('cart.remove', $id) }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-danger">Remove</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- 🧾 CHECKOUT SECTION -->
      <div class="col-md-5">
        <h5 class="mb-3">Shipping Address</h5>
        <form action="{{ route('checkout.store') }}" method="POST" class="mb-4">
          @csrf
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" required>
          </div>
          <div class="mb-3 d-flex gap-2">
            <input type="text" name="city" class="form-control" placeholder="City" required>
            <input type="text" name="province" class="form-control" placeholder="Province" required>
          </div>
          <div class="mb-3 d-flex gap-2">
            <input type="text" name="zip_code" class="form-control" placeholder="Zip Code" required>
            <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
          </div>

          <h5 class="mb-3 mt-4">Order Summary</h5>
          <ul class="list-group mb-3">
            @foreach($cart as $id => $item)
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                  <strong>{{ $item['name'] }}</strong><br>
                  <small>₱{{ number_format($item['price'], 2) }} × {{ $item['quantity'] }}</small>
                </div>
                <span>₱{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
              </li>
            @endforeach
            <li class="list-group-item d-flex justify-content-between">
              <strong>Total</strong>
              <strong>₱{{ number_format($grandTotal, 2) }}</strong>
            </li>
          </ul>

          <button type="submit" class="btn btn-dark w-100">Place Order</button>
        </form>
      </div>
    </div>

  @else
    <div class="alert alert-warning">Your cart is empty.</div>
  @endif
</div>
</body>
</html>
