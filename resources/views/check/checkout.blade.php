@extends("layout-shop.menu")
@section("content-1")

<style>
    body {
        background: #f5f6fa !important;
    }

    .checkout-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .summary-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* បន្ថែមស្ទីលសម្រាប់ប្រអប់ QR */
    .qr-section {
        border: 2px dashed #eee;
        border-radius: 10px;
        padding: 15px;
        background: #fafafa;
        text-align: center;
    }
</style>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-7">
            <div class="checkout-card">

                <div class="brand-section d-flex align-items-center mb-3">
                    <div class="brand-icon me-2">
                        <div class="slash gold"></div>
                        <div class="slash blue"></div>
                    </div>
                    <div class="brand-text text-warning fw-bold">Checkout Information</div>
                </div>

                <form id="checkoutForm">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name Khmer</label>
                            <input type="text" id="lastName" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Name English</label>
                            <input type="text" id="fullName" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" id="phoneNumber" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Telegram Username</label>
                            <input type="text" id="telegramUser" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gmail</label>
                            <input type="email" id="gmail" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Shipping Company</label>
                            <select id="shippingCompany" class="form-select" required>
                                <option value="">-- Select Shipping --</option>
                                <option value="J&T">J&T</option>
                                <option value="A&T">វីរះប៊ុនថាំ</option>
                                <option value="F&T">DRSB Express</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Commune</label>
                            <input type="text" id="commune" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phum</label>
                            <input type="text" id="phum" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">District</label>
                            <input type="text" id="district" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Province</label>
                            <input type="text" id="rovance" class="form-control">
                        </div>
                    </div>

                </form>
            </div>
        </div>

        <div class="col-md-5">
            <div class="summary-card">

                <div class="brand-section d-flex align-items-center mb-3">
                    <div class="brand-icon me-2">
                        <div class="slash gold"></div>
                        <div class="slash blue"></div>
                    </div>
                    <div class="brand-text text-warning fw-bold">Order Summary</div>
                </div>

                <div id="orderList"></div>

                <div class="border-top mt-3 pt-3">
                    <h5 class="d-flex justify-content-between">
                        <span class="text-dark">SubTotal:</span>
                        <span class="text-dark">$<span id="summarySubTotal">0.00</span></span>
                    </h5>

                    <h4 class="d-flex justify-content-between fw-bold mt-2">
                        <span class="text-danger">Total:</span>
                        <span class="text-danger">$<span id="summaryTotal">0.00</span></span>
                    </h4>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('check.cart') }}" class="btn btn-outline-secondary w-50 fw-bold">
                        Back to Cart
                    </a>
                    <button type="submit" form="checkoutForm" id="confirmBtn" class="btn btn-success w-50 fw-bold">
                        Confirm Order
                    </button>
                </div>

            </div>
        </div>

    </div>
</div>



<script>
    let cart = JSON.parse(localStorage.getItem("cartData")) || [];

        function renderCheckout() {
            const $orderList = document.getElementById("orderList");
            const $subTotalEl = document.getElementById("summarySubTotal");
            const $totalEl = document.getElementById("summaryTotal");

            if (cart.length === 0) {
                $orderList.innerHTML = "<p class='text-muted'>Your cart is empty.</p>";
                return;
            }

            let html = "";
            let subTotal = 0;

            cart.forEach(item => {
                if (!item.qty) item.qty = 1;
                let totalItem = item.qty * item.price;
                subTotal += totalItem;

                html += `
                    <div class="d-flex align-items-center mb-2 border-bottom pb-2">
                        <img src="${item.image}" style="width:70px;height:70px;object-fit:cover" class="rounded me-3">
                        <div class="flex-grow-1">
                            <div class="fw-bold">${item.name}</div>
                            <div class="text-danger">$${parseFloat(item.price).toFixed(2)}</div>
                            <div class="fw-bold">Qty: ${item.qty}</div>
                        </div>
                        <div class="fw-bold">$${totalItem.toFixed(2)}</div>
                    </div>`;
            });

            $orderList.innerHTML = html;
            $subTotalEl.innerText = subTotal.toFixed(2);
            $totalEl.innerText = subTotal.toFixed(2);
        }

        document.addEventListener("DOMContentLoaded", renderCheckout);



const confirmBtn = document.getElementById("confirmBtn");

document.getElementById("checkoutForm").addEventListener("submit", function (e) {
    e.preventDefault();
    
    confirmBtn.disabled = true;
    confirmBtn.innerText = "Processing..."; // បង្ហាញ loading

    let dataToSend = {
        lastName: document.getElementById("lastName").value,
        fullName: document.getElementById("fullName").value,
        phoneNumber: document.getElementById("phoneNumber").value,
        telegramUser: document.getElementById("telegramUser").value,
        gmail: document.getElementById("gmail").value,
        shippingCompany: document.getElementById("shippingCompany").value,
        commune: document.getElementById("commune").value,
        phum: document.getElementById("phum").value,
        district: document.getElementById("district").value,
        rovance: document.getElementById("rovance").value,
        total: parseFloat(document.getElementById("summaryTotal").innerText) || 0,
        cart: cart
    };

    fetch("{{ route('checkout.store') }}", {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
        body: JSON.stringify(dataToSend)
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            localStorage.removeItem("cartData");
            window.location.href = "{{ route('thank.you') }}";
        } else {
            alert("Error: " + data.message);
            confirmBtn.disabled = false;
            confirmBtn.innerText = "Confirm Order";
        }
    })
    .catch(err => {
        alert("Something went wrong. Please try again.");
        confirmBtn.disabled = false;
        confirmBtn.innerText = "Confirm Order";
        console.error(err);
    });
});


</script>


@endsection



