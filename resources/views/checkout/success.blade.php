@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h2 class="text-success mb-4">✅ Order Placed Successfully!</h2>
    <p>Thank you for your purchase. We’ll ship your items soon.</p>
    <a href="{{ route('shop') }}" class="btn btn-dark mt-3">Continue Shopping</a>
</div>
@endsection
