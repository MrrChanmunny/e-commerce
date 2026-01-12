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
        /* 
        contact us */

        .contact-icon {
            font-size: 1.2rem;
            color: #0d6efd;
        }

        .hover-card {
            transition: 0.3s ease;
        }

        .hover-card:hover {
            transform: translateY(-6px);
        }

        .gradient-box {
            background: linear-gradient(135deg, #0d6efd, #6f42c1);
            color: white;
        }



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

        /* ✅ SHOW DROPDOWN ON HOVER */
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

            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="#">
                <img src="{{ asset('Slide-Perfume/img2.jpg') }}" alt="Munny PerfumeShop" width="40" height="40"
                    class="rounded-circle">
                <span>Munny PerfumeShop</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link fw-semibold active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" name="brands" href="#brands">Brands</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="#">Shop</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="#contact">Contact</a></li>
                </ul>

                <div class="d-flex gap-2 align-items-center">
                    <a class="btn btn-outline-dark rounded-pill px-4" href="#products">Menu</a>
                    <a href="{{ route('login') }}" class="btn btn-dark rounded-pill px-4">Login / Sign Up</a>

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
                                <div id="cart-items" class="cart-items mb-3"
                                    style="max-height: 250px; overflow-y: auto"></div>
                            </li>

                            <li>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('check.cart') }}" class="btn btn-outline-primary btn-sm w-50"
                                        id="viewCartBtn">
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


    <!-- SLIDER -->
    <div class="container mt-4">
        <div class="card cart-card p-2">
            <h2 class="fw-bold mb-4 text-center">Featured Collection</h2>

            <div class="swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="{{ asset('Slide-Perfume/img1.jpg') }}">
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('Slide-Perfume/img2.jpg') }}">
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('Slide-Perfume/img3.jpg') }}">
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('Slide-Perfume/img4.jpg') }}">
                    </div>
                    <div class="swiper-slide">
                        <img src="{{ asset('Slide-Perfume/img5.jpg') }}">
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>


    <!-- Name Our PRODUCTS -->

    <div class="container mt-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Our Products</h2>
            <p class="text-muted">Explore our exclusive collection of perfumes</p>
        </div>
    </div>

    <!-- PRODUCTS -->
    <div class="container mt-5" id="products">
        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 product-card">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" class="card-img-top rounded-top-4"
                                style="height:220px; object-fit:cover;">
                        @endif

                        <div class="card-body text-center">
                            <h6 class="fw-semibold mb-1 product-name">{{ $product->name }}</h6>
                            <p class="text-muted mb-2 product-price">${{ number_format($product->price, 2) }}</p>
                        </div>

                        <div class="card-footer bg-white border-0 text-center pb-3">
                            <button class="btn btn-primary btn-sm w-100 btn-add">Add to cart</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted">No products</div>
            @endforelse
        </div>
    </div>

    {{-- image of all products --}}
    <div class="container mt-5 mb-5" id="brands">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Brands</h2>
            <p class="text-muted">Explore our exclusive perfume brands</p>
        </div>

        <div class="row g-4">

            <!-- Versace -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 brand-card">
                    <img src="{{ asset('brands/versace.jpg') }}" class="card-img-top rounded-top-4"
                        style="height:220px; object-fit:cover;">

                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">Versace</h5>
                        <p class="text-muted small mb-2">Luxury Italian Brand</p>
                        <p class="text-muted small mb-2">Fresh citrus, woody & masculine</p>

                        <span class="badge bg-primary">
                            New Arrival
                        </span>
                    </div>
                </div>
            </div>

            <!-- Valentino -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 brand-card">
                    <img src="{{ asset('brands/valentino.jpg') }}" class="card-img-top rounded-top-4"
                        style="height:220px; object-fit:cover;">

                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">Valentino</h5>
                        <p class="text-muted small mb-2">Jean Paul Collection</p>
                        <p class="text-muted small mb-2">Fresh citrus, woody & masculine</p>

                        <span class="badge bg-success">
                            New Arrival
                        </span>
                    </div>
                </div>
            </div>

            <!-- Jean Paul -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 brand-card">
                    <img src="{{ asset('brands/jeanpual.jpg') }}" class="card-img-top rounded-top-4"
                        style="height:220px; object-fit:cover;">

                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">Jean Paul</h5>
                        <p class="text-muted small mb-2">Modern & Bold Scents</p>
                        <p class="text-muted small mb-2">Fresh citrus, woody & masculine</p>

                        <span class="badge bg-warning text-dark">
                            Best Seller
                        </span>
                    </div>
                </div>
            </div>

            <!-- Dior -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 brand-card">
                    <img src="{{ asset('brands/9pm.jpg') }}" class="card-img-top rounded-top-4"
                        style="height:220px; object-fit:cover;">

                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">Afnan 9 Pm</h5>
                        <p class="text-muted small mb-2">French Elegance</p>
                        <p class="text-muted small mb-2">Fresh citrus, woody & masculine</p>

                        <span class="badge bg-dark">
                            Best Seller
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>



    <!-- Contact Us Section -->

    <div class="container mt-5 mb-5" id="contact">

        <!-- Header -->
        <div class="gradient-box rounded-4 p-4 mb-4">
            <h3 class="fw-bold mb-1">Contact Us</h3>
            <p class="mb-0">We’re here to help you anytime</p>
        </div>

        <!-- Main Card -->
        <div class="card shadow-lg rounded-4 border-0 p-4 p-md-5">
            <div class="row g-4">

                <!-- Contact Info -->
                <div class="col-md-6">
                    <h5 class="fw-semibold mb-3">Get in Touch</h5>
                    <p class="text-muted mb-4">
                        Have questions or need assistance? Reach out to our friendly support team.
                    </p>

                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-telephone-fill me-3 contact-icon"></i>
                            <span>+855 12 111 222</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="bi bi-envelope-fill me-3 contact-icon"></i>
                            <span>vutychanmunny@gmail.com</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="bi bi-geo-alt-fill me-3 contact-icon"></i>
                            <span>123 Perfume St, Tuol Kork, Phnom Penh, Cambodia</span>
                        </li>
                    </ul>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 mt-3">
                        <a href="tel:+15551234567" class="btn btn-outline-primary rounded-pill">
                            <i class="bi bi-telephone"></i> Call
                        </a>
                        <a href="mailto:support@chanmunny.com" class="btn btn-outline-secondary rounded-pill">
                            <i class="bi bi-envelope"></i> Email
                        </a>
                    </div>

                    <!-- Social -->
                    <div class="mt-4">
                        <a href="#" class="text-dark me-3"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-dark me-3"><i class="bi bi-instagram fs-4"></i></a>
                        <a href="#" class="text-dark"><i class="bi bi-twitter-x fs-4"></i></a>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-md-6">
                    <form class="bg-light rounded-4 p-4 shadow-sm">
                        <h5 class="fw-semibold mb-3">Send a Message</h5>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="name" placeholder="Name">
                            <label for="name">Full Name</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="email" placeholder="Email">
                            <label for="email">Email Address</label>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control" id="message" placeholder="Message"
                                style="height: 120px"></textarea>
                            <label for="message">Message</label>
                        </div>

                        <button class="btn btn-primary w-100 rounded-pill">
                            Send Message <i class="bi bi-send ms-1"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>

        <!-- Info Cards -->
        <div class="row mt-5 g-3">
            <div class="col-md-4">
                <div class="card hover-card border-0 shadow-sm rounded-4 text-center p-3">
                    <i class="bi bi-clock fs-2 text-primary"></i>
                    <h6 class="fw-semibold mt-2">Working Hours</h6>
                    <p class="text-muted small mb-0">Mon – Sat: 9AM – 8PM</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card hover-card border-0 shadow-sm rounded-4 text-center p-3">
                    <i class="bi bi-truck fs-2 text-success"></i>
                    <h6 class="fw-semibold mt-2">Order Support</h6>
                    <p class="text-muted small mb-0">Fast order tracking</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card hover-card border-0 shadow-sm rounded-4 text-center p-3">
                    <i class="bi bi-shield-check fs-2 text-warning"></i>
                    <h6 class="fw-semibold mt-2">Secure Help</h6>
                    <p class="text-muted small mb-0">Safe & private</p>
                </div>
            </div>
        </div>

        <!-- Map -->
        <div class="rounded-4 overflow-hidden shadow-sm mt-5">
            <iframe
                src="https://maps.google.com/maps?q=Tuol%20Kork%2C%20Phnom%20Penh&t=&z=15&ie=UTF8&iwloc=&output=embed"
                width="100%" height="300" style="border:0;" loading="lazy">
            </iframe>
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
        $(document).ready(function () {
            const $searchInput = $('#searchInput');
            const $resultsDiv = $('#searchResults');

            $searchInput.on('input', function () {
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
                    , success: function (data) {
                        $resultsDiv.html(""); // Clear old results

                        if (data.length === 0) {
                            $resultsDiv.html("<p class='text-muted'>No phones found.</p>");
                            return;
                        }

                        data.forEach(function (item) {
                            const $link = $('<a></a>')
                                .attr('href', /details/${ item.brand } / ${ item.id })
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
                    , error: function (err) {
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
        $(document).ready(function () {
            updateMiniCartCount();
        });

        // Example: If you have "add to cart" buttons elsewhere
        $(".add-to-cart-btn").click(function () {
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