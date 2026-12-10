
@extends('layouts.shop')

@section('title', 'Checkout - TechNotes Shop')

@section('content')

<div class="container py-5">

    <h1 class="fw-bold mb-4">Checkout</h1>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    <div class="row g-4">

        <!-- Customer Information -->
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">Delivery Information</h4>

                    <form
    action="{{ route('shop.order.store') }}"
    data-cod-action="{{ route('shop.order.store') }}"
    data-safepay-action="{{ route('safepay.checkout') }}"
    method="POST"
    id="checkoutForm">
    @csrf

    <input type="hidden" name="cart_data" id="cartData">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="customer_name" class="form-control"
       placeholder="Enter your full name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" class="form-control"
       placeholder="Enter your email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="tel" name="phone" class="form-control"
       placeholder="Enter your phone number" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Delivery Address</label>
                            <textarea name="address" id="deliveryAddress" class="form-control" rows="3"
          placeholder="Enter your complete address"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">City</label>
                            <input type="text" name="city" id="deliveryCity" class="form-control"
       placeholder="Enter your city">
                        </div>

                       <div class="form-check mb-3">
    <input class="form-check-input" type="radio"
        name="payment" id="cod"
        value="cash_on_delivery" checked>

    <label class="form-check-label" for="cod">
        Cash on Delivery
    </label>
</div>

<div class="form-check mb-3">
    <input class="form-check-input" type="radio"
        name="payment" id="card"
        value="safepay">

    <label class="form-check-label" for="card">
        Debit / Credit Card (Safepay)
    </label>
</div>

                        <button type="submit" class="btn btn-dark w-100 mt-3">
                            Place Order
                        </button>

                    </form>

                </div>
            </div>

        </div>

        <!-- Order Summary -->
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">Your Order</h4>

                    <div id="checkoutItems"></div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal</span>
                        <strong id="checkoutSubtotal">Rs. 0</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Delivery Charges</span>
                        <strong id="checkoutDelivery">Rs. 0</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <h5 class="fw-bold">Total</h5>
                        <h5 class="fw-bold" id="checkoutTotal">Rs. 100</h5>
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>


<script>

let checkoutCart = JSON.parse(localStorage.getItem('shopCart')) || [];

let hasPhysicalBook = checkoutCart.some(item => item.format === 'physical');

document.getElementById('deliveryAddress').required = hasPhysicalBook;
document.getElementById('deliveryCity').required = hasPhysicalBook;

let checkoutItems = document.getElementById('checkoutItems');
let subtotal = 0;

let deliveryCharges = 0;

if (checkoutCart.length === 0) {

    checkoutItems.innerHTML = '<p class="text-muted">Your cart is empty.</p>';

} else {

    checkoutCart.forEach(item => {

        let itemTotal = item.price * item.quantity;
        subtotal += itemTotal;

        if (item.format === 'physical') {
    deliveryCharges = 100;
}

        checkoutItems.innerHTML += `
            <div class="d-flex justify-content-between mb-3">
                <div>
                    <strong>${item.name}</strong>

<p class="text-muted small mb-0">
    Format: ${item.format === 'physical' ? 'Physical Book' : 'Digital eBook'}
</p>

<p class="text-muted small mb-0">
    Quantity: ${item.quantity}
</p>
                </div>

                <strong>Rs. ${itemTotal}</strong>
            </div>
        `;

    });

}

document.getElementById('checkoutSubtotal').innerText = 'Rs. ' + subtotal;
document.getElementById('checkoutDelivery').innerText = 'Rs. ' + deliveryCharges;
document.getElementById('checkoutTotal').innerText = 'Rs. ' + (subtotal + deliveryCharges);

document.getElementById('checkoutForm').addEventListener('submit', function (event) {

    if (checkoutCart.length === 0) {
        event.preventDefault();
        alert('Your cart is empty. Please add books first.');
        return;
    }

    document.getElementById('cartData').value = JSON.stringify(checkoutCart);

        // Select the correct payment route
    let selectedPayment = document.querySelector(
        'input[name="payment"]:checked'
    ).value;

    if (selectedPayment === 'safepay') {
        this.action = this.dataset.safepayAction;
    } else {
        this.action = this.dataset.codAction;
    }

});

@if(session('success'))
    localStorage.removeItem('shopCart');
@endif

</script>

@endsection
