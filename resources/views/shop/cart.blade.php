@extends('layouts.shop')

@section('title', 'Shopping Cart - TechNotes Shop')

@section('content')

<div class="container py-5">

    <h1 class="fw-bold mb-4">Shopping Cart</h1>

    <div class="row g-4">

        <!-- Cart Products -->
        <div class="col-lg-8">
            <div id="fullCartItems"></div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h4 class="fw-bold mb-4">Order Summary</h4>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal</span>
                        <strong id="fullCartSubtotal">Rs. 0</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Delivery Charges</span>
                        <strong id="fullCartDelivery">Rs. 0</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fw-bold">Total</h5>
                        <h5 class="fw-bold" id="fullCartTotal">Rs. 100</h5>
                    </div>

                    <a href="{{ route('shop.checkout') }}" class="btn btn-dark w-100">
    Proceed to Checkout
</a>

                </div>
            </div>

        </div>

    </div>

</div>

<script>

// Get saved cart products  we used local storage to save data in browser
let cartItems = JSON.parse(localStorage.getItem('shopCart')) || [];

let cartContainer = document.getElementById('fullCartItems');
let subtotal = 0;

let deliveryCharges = 0;

if (cartItems.length === 0) {

    cartContainer.innerHTML = '<p class="text-muted">Your cart is empty.</p>';

} else {

    cartItems.forEach(item => {

        let itemTotal = item.price * item.quantity;
        subtotal += itemTotal;

        if (item.format === 'physical') {
    deliveryCharges = 100;
}

        cartContainer.innerHTML += `
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h5 class="fw-bold">${item.name}</h5>
                            <p class="text-muted mb-0">Rs. ${item.price} each</p>

                            <p class="text-muted mb-0">
    Format: ${item.format === 'physical' ? 'Physical Book' : 'Digital eBook'}
</p>
                            <div class="d-flex align-items-center gap-2 mt-2">
    <button class="btn btn-sm btn-outline-dark"
            onclick="updateQuantity(${cartItems.indexOf(item)}, -1)">−</button>

    <span>${item.quantity}</span>

    <button class="btn btn-sm btn-outline-dark"
            onclick="updateQuantity(${cartItems.indexOf(item)}, 1)">+</button>

    <button class="btn btn-sm btn-outline-danger ms-2"
            onclick="removeProduct(${cartItems.indexOf(item)})">
        <i class="bi bi-trash"></i>
    </button>
</div>
                        </div>

                        <strong>Rs. ${itemTotal}</strong>

                    </div>
                </div>
            </div>
        `;

    });

}

document.getElementById('fullCartSubtotal').innerText = 'Rs. ' + subtotal;
document.getElementById('fullCartTotal').innerText = 'Rs. ' + (subtotal + deliveryCharges);
document.getElementById('fullCartDelivery').innerText = 'Rs. ' + deliveryCharges;

// Update product quantity
function updateQuantity(index, change) {

    cartItems[index].quantity += change;

    if (cartItems[index].quantity <= 0) {
        cartItems.splice(index, 1);
    }

    localStorage.setItem('shopCart', JSON.stringify(cartItems));

    location.reload();
}

// Remove product
function removeProduct(index) {

    cartItems.splice(index, 1);

    localStorage.setItem('shopCart', JSON.stringify(cartItems));

    location.reload();
}

</script>

@endsection