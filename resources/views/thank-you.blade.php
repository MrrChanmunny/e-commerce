@extends("layout-shop.menu")
@section("content-1")

<div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="thank-card text-center p-5">
        <div class="icon mb-3">✔</div>

        <h2 class="fw-bold mb-3">Thank You!</h2>
        <p class="text-muted mb-4">
            Your order has been successfully placed.<br>
            Our team will contact you shortly.
        </p>

        <a href="/" class="btn btn-primary btn-lg px-5">
            Continue Shopping
        </a>
    </div>
</div>

<style>
    body {
        background: linear-gradient(135deg, #eef2ff, #f8fafc);
    }

    .thank-card {
        max-width: 520px;
        width: 100%;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        animation: fadeUp 0.6s ease;
    }

    .thank-card .icon {
        width: 70px;
        height: 70px;
        margin: 0 auto;
        border-radius: 50%;
        background: linear-gradient(135deg, #4f46e5, #3b82f6);
        color: #fff;
        font-size: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4);
    }

    .btn-primary {
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(59, 130, 246, 0.4);
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>


@endsection