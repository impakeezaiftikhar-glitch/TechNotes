<div class="shop-cart-sidebar">

    <!-- Arrow Button -->
    <button type="button" class="cart-toggle-btn" id="cartToggle">
        <i class="bi bi-chevron-right" id="cartArrow"></i>
    </button>

    <!-- Cart Content -->
    <div class="shop-cart-content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">My Cart</h4>
            <span class="badge bg-dark" id="cartCount">0 Items</span>
        </div>

        <hr>

        <div id="cartItems"></div>

        <div class="cart-bottom">
            <hr>

            <div class="d-flex justify-content-between mb-3">
                <strong>Subtotal</strong>
                <strong id="cartSubtotal">Rs. 0</strong>
            </div>

            <a href="{{ route('shop.cart') }}" class="btn btn-dark w-100">
                View Cart
            </a>
        </div>

    </div>

</div>


<script>
   
const cartSidebar = document.querySelector('.shop-cart-sidebar');
const cartToggle = document.getElementById('cartToggle');
const cartArrow = document.getElementById('cartArrow');
cartSidebar.classList.add('cart-closed');

cartToggle.addEventListener('click', function () {
    cartSidebar.classList.toggle('cart-closed');

    if (cartSidebar.classList.contains('cart-closed')) {
        cartArrow.classList.remove('bi-chevron-right');
        cartArrow.classList.add('bi-chevron-left');
    } else {
        cartArrow.classList.remove('bi-chevron-left');
        cartArrow.classList.add('bi-chevron-right');
    }
});

// Load saved cart
let cartItems = JSON.parse(localStorage.getItem('shopCart')) || [];


// Add product to cart
document.addEventListener('click', function (event) {

    let button = event.target.closest('.add-to-cart-btn');

    if (!button) return;

    let id = button.dataset.id;
    let name = button.dataset.name;
    let price = Number(button.dataset.price);
    let type = button.dataset.type;


// Get selected format
let selectedFormat = type;

if (type === 'both') {

    let productContainer = button.closest('.card') ||
                           button.closest('.col-md-7');

    let formatSelector = productContainer
        ? productContainer.querySelector('.bookFormat, #bookFormat')
        : null;

    if (!formatSelector || !formatSelector.value) {

        Swal.fire({
            icon: "error",
            title: "Book Format Required",
            text: "Please select a book format first!",
            confirmButtonText: "Okay"
        });

        return;
    }

    selectedFormat = formatSelector.value;
}

    // Check if same book with same format already exists
    let existingProduct = cartItems.find(item =>
        String(item.id) === String(id) &&
        item.format === selectedFormat
    );

    if (existingProduct) {
        existingProduct.quantity++;
    } else {
        cartItems.push({
            id: Number(id),
            name: name,
            price: price,
            quantity: 1,
            format: selectedFormat
        });
    }

    localStorage.setItem('shopCart', JSON.stringify(cartItems));

    window.dispatchEvent(new Event('cartUpdated'));

    displayCart();

    Swal.fire({
    icon: "success",
    title: "Added to Cart!",
    text: "Book added to cart successfully!",
    timer: 2000,
    showConfirmButton: false
});
});


// Display cart products
function displayCart() {

    let cartContainer = document.getElementById('cartItems');
    let cartCount = document.getElementById('cartCount');
    let cartSubtotal = document.getElementById('cartSubtotal');

    let totalItems = 0;
    let subtotal = 0;

    cartContainer.innerHTML = '';

    if (cartItems.length === 0) {
        cartContainer.innerHTML = `
            <div class="empty-cart text-center">
                <i class="bi bi-cart3"></i>
                <h6 class="fw-bold mt-3">Your cart is empty</h6>
                <p class="text-muted small">Add products to get started.</p>
            </div>
        `;
    }

    cartItems.forEach((item, index) => {

        totalItems += item.quantity;
        subtotal += item.price * item.quantity;

        cartContainer.innerHTML += `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-1">${item.name}</h6>
                    <small class="text-muted">Rs. ${item.price}</small>

                    <small class="d-block text-muted">
    Format: ${item.format === 'physical' ? 'Physical Book' : 'Digital eBook'}
</small>

                    <div class="d-flex align-items-center gap-2 mt-2">
                        <button class="btn btn-sm btn-outline-dark"
                                onclick="updateSidebarQuantity(${index}, -1)">−</button>

                        <span>${item.quantity}</span>

                        <button class="btn btn-sm btn-outline-dark"
                                onclick="updateSidebarQuantity(${index}, 1)">+</button>
                    </div>
                </div>

                <button class="btn btn-sm btn-outline-danger"
                        onclick="removeCartItem(${index})">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            <hr>
        `;
    });

    cartCount.innerText = totalItems + (totalItems === 1 ? ' Item' : ' Items');

    // Update header cart count
let headerCartCount = document.getElementById('headerCartCount');

if (headerCartCount) {
    headerCartCount.innerText = totalItems;
}
    cartSubtotal.innerText = 'Rs. ' + subtotal;
}

// Remove product
function removeCartItem(index) {

    cartItems.splice(index, 1);

    localStorage.setItem('shopCart', JSON.stringify(cartItems));

    displayCart();
}

// Update quantity
function updateSidebarQuantity(index, change) {

    cartItems[index].quantity += change;

    if (cartItems[index].quantity <= 0) {
        cartItems.splice(index, 1);
    }

    localStorage.setItem('shopCart', JSON.stringify(cartItems));

    displayCart();
}

// Display saved cart on page load
displayCart();

</script>

