@extends("layout-shop.menu")
@section("content-1")


<style>
    body {
        background: #f5f6fa !important;
    }

    .cart-section {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .cart-total {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
</style>

<div class="container mt-3">
    <div class="col-md-12">
        <div class="row d-flex">
            <div class="col-md-7 mt-4">
                <div class="cart-section">
                    <div class="brand-section d-flex align-items-center mb-3">
                        <div class="brand-icon">
                            <div class="slash gold"></div>
                            <div class="slash blue"></div>
                        </div>
                        <div class="brand-text text-warning fw-bold">Shopping Cart</div>
                    </div>

                    <div id="cartDisplay"></div>

                    <div id="cartActions" class="mt-3" style="display:none">
                        <div class="d-flex justify-content-between align-items-center">
                            <button id="clearCart" class="btn btn-outline-danger">Clear Cart</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE CART TOTAL -->
            <div class="col-md-5 mt-4">
                <div class="cart-total">
                    <div class="brand-section d-flex align-items-center">
                        <div class="brand-icon mt-2">
                            <div class="slash gold"></div>
                            <div class="slash blue"></div>
                        </div>
                        <div class="brand-text text-warning fw-bold mt-2">Cart Total</div>
                    </div>

                    <div class="d-flex justify-content-between mt-4 border-bottom pb-2">
                        <strong>SubTotal:</strong>
                        <strong>$<span id="subTotal">0.00</span></strong>
                    </div>

                    <div class="d-flex justify-content-between mt-2">
                        <strong>Total:</strong>
                        <strong>$<span id="totalPrice">0.00</span></strong>
                    </div>

                    <a href="/checkout" class="btn btn-sm w-100 btn-success fw-bold mt-3">
                        Checkout
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let cart = JSON.parse(localStorage.getItem("cartData")) || [];

function saveCart() {
    localStorage.setItem("cartData", JSON.stringify(cart));
}

function renderCart() {
    const $cartDisplay = $("#cartDisplay");
    const $cartActions = $("#cartActions");
    const $subTotalEl = $("#subTotal");
    const $totalPriceEl = $("#totalPrice");

    if (cart.length === 0) {
        $cartDisplay.html('<p class="text-muted">Your cart is empty</p>');
        $cartActions.hide();
        $subTotalEl.text("0.00");
        $totalPriceEl.text("0.00");
        return;
    }

    $cartActions.show();

    let html = "";
    let subTotal = 0;

    cart.forEach((item, i) => {
        if (!item.qty) item.qty = 1;
        const itemTotal = item.qty * item.price;
        subTotal += itemTotal;

        html += `
        <div class="d-flex align-items-center mb-2 border-bottom pb-2">
            <img src="${item.image}" style="width:70px;height:70px;object-fit:cover" class="rounded me-3">

            <div class="flex-grow-1">
                <div class="fw-bold">${item.name}</div>
                <div class="text-danger">$${parseFloat(item.price).toFixed(2)}</div>


                <div class="d-flex align-items-center mt-1">
                    <button class="btn btn-sm btn-outline-secondary qty-minus" data-index="${i}">−</button>
                    <span class="mx-2 fw-bold">${item.qty}</span>
                    <button class="btn btn-sm btn-outline-secondary qty-plus" data-index="${i}">+</button>
                </div>
            </div>

            <div class="text-end me-3 fw-bold">$${itemTotal.toFixed(2)}</div>
            <button class="btn btn-sm btn-outline-danger remove-item" data-index="${i}">Delete</button>
        </div>`;
    });

    $cartDisplay.html(html);
    $subTotalEl.text(subTotal.toFixed(2));
    $totalPriceEl.text(subTotal.toFixed(2));

    $(".remove-item").on("click", function () {
        let index = $(this).data("index");
        cart.splice(index, 1);
        saveCart();
        renderCart();
    });

    $(".qty-plus").on("click", function () {
        let index = $(this).data("index");
        cart[index].qty++;
        saveCart();
        renderCart();
    });

    $(".qty-minus").on("click", function () {
        let index = $(this).data("index");
        if (cart[index].qty > 1) cart[index].qty--;
        saveCart();
        renderCart();
    });
}

$("#clearCart").on("click", function () {
    if (confirm("Do you want to clear the entire cart?")) {
        cart = [];
        saveCart();
        renderCart();
    }
});

$(document).ready(function () {
    renderCart();
});
</script>


@endsection



