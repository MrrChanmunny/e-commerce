<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfume Shop</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        .cart-card {
            border: none;
            border-radius: 25px;
            background: transparent;
        }

        .cart-items img {
            width: 40px;
            height: 40px;
            object-fit: cover;
        }

        body {
            background-color: #f0f2f5;
            padding-top: 80px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Swiper */
        .swiper {
            width: 100%;
            height: 500px;
            border-radius: 20px;
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .swiper-pagination-bullet {
            background: #fff;
            opacity: 0.7;
            width: 10px;
            height: 10px;
        }

        .swiper-pagination-bullet-active {
            background: #e9ecef !important;
            opacity: 1;
            height: 25px;
            border-radius: 5px;
        }

        .card:hover {
            transform: translateY(-5px);
            transition: 0.3s ease;
        }
        .dropdown:hover .dropdown-menu {
            display: block;
            margin-top: 0;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">PerfumeShop</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link fw-semibold active" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="#">Brands</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="#">Shop</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="#">Contact</a></li>
            </ul>

            <div class="d-flex gap-2 align-items-center">
                <a class="btn btn-outline-dark rounded-pill px-4">Menu</a>
                <a class="btn btn-outline-dark rounded-pill px-4">Order</a>
                <a class="btn btn-dark rounded-pill px-4">Login / Sign Up</a>

                <!-- CART -->
                <div class="dropdown ms-2">
                    <!--  removed data-bs-toggle -->
                    <button class="btn position-relative">
                        <i class="bi bi-cart fs-4"></i>
                        <span id="cart-count"
                            class="position-absolute top-0 start-100 translate-middle badge bg-danger">0</span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end p-3 shadow" style="width:320px">
                        <li class="fw-bold text-center mb-2">🛒 Your Cart</li>
                        <li>
                            <div id="cart-items" class="cart-items"></div>
                        </li>
                        <li>
              <div
                id="cart-items"
                class="cart-items mb-3"
                style="max-height: 250px; overflow-y: auto"
              ></div>
            </li>

            <li>
  <div class="d-flex gap-2">
    <a href="/cart" class="btn btn-outline-primary btn-sm w-50" id="viewCartBtn">
      View Cart (<span id="miniCartCount">0</span>)
    </a>

    <a href="/checkout" class="btn btn-outline-success btn-sm w-50">
      Checkout
    </a>
  </div>
</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</nav>





<div class="container mt-5">
    <div class="row g-4">
      @yield("content-1")
    </div>
</div>




<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
new Swiper('.swiper', {
    direction: 'vertical',
    loop: true,
    speed: 400,
    autoplay: { delay: 3000 },
    pagination: { el: '.swiper-pagination', clickable: true },
    mousewheel: true,
    grabCursor: true,
});
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {

    let cart = JSON.parse(localStorage.getItem("cartData")) || [];

    const cartItems = document.getElementById("cart-items");
    const cartCount = document.getElementById("cart-count");

    function saveCart() {
        localStorage.setItem("cartData", JSON.stringify(cart));
    }

    function renderCart() {
        cartItems.innerHTML = "";

        if (cart.length === 0) {
            cartItems.innerHTML = '<p class="text-muted text-center">Cart is empty</p>';
            cartCount.textContent = 0;
            return;
        }

        cart.forEach((item, i) => {
            cartItems.innerHTML += `
                <div class="d-flex align-items-center mb-2">
                    <img src="${item.image}" class="rounded me-2">
                    <div class="flex-grow-1">
                        <div class="small fw-bold">${item.name}</div>
                        <div class="small text-danger">$${item.price}</div>
                    </div>
                    <button class="btn btn-sm text-danger remove" data-i="${i}">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
        });

        cartCount.textContent = cart.length;
        saveCart();

        document.querySelectorAll(".remove").forEach(btn => {
            btn.onclick = () => {
                cart.splice(btn.dataset.i, 1);
                renderCart();
            };
        });
    }

    document.querySelectorAll(".btn-add").forEach(btn => {
        btn.onclick = () => {
            const card = btn.closest(".product-card");
            const name = card.querySelector(".product-name").innerText;
            const price = card.querySelector(".product-price").innerText.replace(/[^0-9.]/g, '');
            const image = card.querySelector("img").src;

            cart.push({ name, price, image });
            renderCart();
        };
    });

    renderCart();
});
</script>



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            const $searchInput = $('#searchInput');
            const $resultsDiv = $('#searchResults');

            $searchInput.on('input', function() {
                const query = $searchInput.val().trim();

                if (query === "") {
                    $resultsDiv.html("");
                    return;
                }

                // Fetch matching phones from server
                $.ajax({
                    url: '/search-phones', // Updated URL
                    type: 'GET'
                    , data: {
                        query: query
                    }
                    , dataType: 'json'
                    , success: function(data) {
                        $resultsDiv.html(""); // Clear old results

                        if (data.length === 0) {
                            $resultsDiv.html("<p class='text-muted'>No phones found.</p>");
                            return;
                        }

                        data.forEach(function(item) {
                            const $link = $('<a></a>')
                                .attr('href', /details/${item.brand}/${item.id})
                                .css({
                                    'text-decoration': 'none'
                                    , 'color': 'inherit'
                                });

                            const $card = $(`
                        <div class="card animate mt-2" style="width: 7.10rem;">
                            <img src="/uploads/${item.brand}s/${item.img}" class="card-img-top" alt="${item.name}">
                            <div class="card-body p-2">
                                <h6 class="card-title fw-bold">${item.name}</h6>
                                <p class="card-text text-danger">$${item.price}</p>
                            </div>
                        </div>
                    `);

                            $link.append($card);
                            $resultsDiv.append($link);
                        });
                    }
                    , error: function(err) {
                        console.error(err);
                        $resultsDiv.html("<p class='text-danger'>Error fetching results.</p>");
                    }
                });

            });
        });

    </script>

<script>
  // Load cart from localStorage
  let cart = JSON.parse(localStorage.getItem("cartData")) || [];

  // Update mini cart count
  function updateMiniCartCount() {
    const totalItems = cart.reduce((sum, item) => sum + (item.qty || 1), 0);
    $("#miniCartCount").text(totalItems);
  }

  // Call this whenever cart changes
  updateMiniCartCount();

  // Optional: You can also update the count when page loads
  $(document).ready(function() {
    updateMiniCartCount();
  });

  // Example: If you have "add to cart" buttons elsewhere
  $(".add-to-cart-btn").click(function() {
    const product = {
      id: $(this).data("id"),
      name: $(this).data("name"),
      price: parseFloat($(this).data("price")),
      image: $(this).data("image"),
      qty: 1
    };

    // Check if product already exists in cart
    const existing = cart.find(item => item.id === product.id);
    if (existing) {
      existing.qty += 1;
    } else {
      cart.push(product);
    }

    // Save and update mini cart
    localStorage.setItem("cartData", JSON.stringify(cart));
    updateMiniCartCount();
  });
</script>

</body>
</html>