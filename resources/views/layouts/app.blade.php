<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Чайный Мир - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        main {
            flex: 1;
        }

        .btn-scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            display: none;
            z-index: 99;
            background-color: #2e7d32;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .btn-scroll-top:hover {
            background-color: #1b5e20;
            transform: translateY(-3px);
        }

        .product-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 12px;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.1);
        }

        .btn-success {
            background-color: #2e7d32;
            border-color: #2e7d32;
        }

        .btn-success:hover {
            background-color: #1b5e20;
            border-color: #1b5e20;
        }

        .btn-outline-success {
            border-color: #2e7d32;
            color: #2e7d32;
        }

        .btn-outline-success:hover {
            background-color: #2e7d32;
            border-color: #2e7d32;
        }

        a {
            text-decoration: none;
        }

        .rating {
            color: #ffc107;
        }

        .carousel-item {
            min-height: 500px;
            background-size: cover;
            background-position: center;
        }

        .carousel-caption {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            bottom: auto;
            background: rgba(0, 0, 0, 0.4);
            border-radius: 20px;
            padding: 30px;
        }

        @media (max-width: 768px) {
            .carousel-item {
                min-height: 350px;
            }

            .carousel-caption h1 {
                font-size: 1.5rem;
            }

            .carousel-caption p {
                font-size: 0.9rem;
            }
        }

        .breadcrumb {
            background-color: transparent;
            padding: 0;
        }

        .breadcrumb-item a {
            color: #2e7d32;
        }

        .breadcrumb-item.active {
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .btn-scroll-top {
                bottom: 15px;
                right: 15px;
                width: 40px;
                height: 40px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    @include('layouts.header')

    <main>
        @yield('content')
    </main>

    @include('layouts.footer')

    <button onclick="scrollToTop()" class="btn-scroll-top" id="scrollTopBtn">
        <i class="fas fa-arrow-up text-white"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.onscroll = function() {
            let btn = document.getElementById('scrollTopBtn');
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                btn.style.display = 'block';
            } else {
                btn.style.display = 'none';
            }
        };

        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // ===== СИНХРОНИЗАЦИЯ СЧЁТЧИКА КОРЗИНЫ ПРИ ЗАГРУЗКЕ СТРАНИЦЫ =====
        document.addEventListener('DOMContentLoaded', function() {
            const cartBadge = document.getElementById('cart-badge');
            if (cartBadge) {
                const count = parseInt(cartBadge.textContent) || 0;
                if (count > 0) {
                    cartBadge.style.display = 'inline-block';
                    cartBadge.textContent = count;
                } else {
                    cartBadge.style.display = 'none';
                }
            }
        });
    </script>
    @stack('scripts')
</body>

</html>