<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-success" href="{{ route('home') }}">
            <i class="fas fa-mug-hot"></i> Чайный Мир
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Главная</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('catalog') }}">Каталог</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">О нас</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contacts') }}">Контакты</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('blog.index') }}">Блог</a>
                </li>
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="{{ route('cart') }}" class="nav-link position-relative d-inline-block">
                        <i class="fas fa-shopping-cart"></i> Корзина
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                              id="cart-badge" 
                              style="{{ session('cart_count', 0) > 0 ? '' : 'display: none;' }} font-size: 0.7rem; padding: 0.25rem 0.5rem; min-width: 1.2rem;">
                            {{ session('cart_count', 0) }}
                        </span>
                    </a>
                </li>

                @auth
                <li class="nav-item">
                    <a href="{{ route('my-orders') }}" class="nav-link">
                        <i class="fas fa-box"></i> Мои заказы
                    </a>
                </li>
                @endauth

                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-id-card"></i> Мой профиль</a></li>
                        <li><a class="dropdown-item" href="{{ route('favorites') }}"><i class="fas fa-heart"></i> Избранное</a></li>
                        @if(Auth::user()->is_admin)
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-success" href="{{ route('admin.dashboard') }}"><i class="fas fa-cog"></i> Админ панель</a></li>
                        @endif
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt"></i> Выйти
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt"></i> Вход
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">
                        <i class="fas fa-user-plus"></i> Регистрация
                    </a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>