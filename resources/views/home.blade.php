@extends('layouts.app')

@section('title', 'Главная')

@section('content')
@if(isset($sliders) && $sliders->count() > 0)
<div id="mainSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
        @foreach($sliders as $key => $slider)
        <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($sliders as $key => $slider)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ asset('storage/' . $slider->image) }}');">
            <div class="carousel-caption">
                @if($slider->title)
                <h1 class="display-4 fw-bold">{{ $slider->title }}</h1>
                @endif
                @if($slider->subtitle)
                <p class="lead">{{ $slider->subtitle }}</p>
                @endif
                @if($slider->button_text && $slider->button_link)
                <a href="{{ $slider->button_link }}" class="btn btn-light btn-lg px-4">{{ $slider->button_text }}</a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Предыдущий</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Следующий</span>
    </button>
</div>
@else
<div class="bg-success text-white text-center py-5">
    <div class="container">
        <h1 class="display-4">Добро пожаловать в Чайный Мир!</h1>
        <p class="lead">Лучший чай со всего света</p>
        <a href="{{ route('catalog') }}" class="btn btn-light btn-lg">Перейти в каталог</a>
    </div>
</div>
@endif

<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold mb-4">Наши категории</h2>
            <div class="underline mx-auto"></div>
        </div>
        @foreach($categories->take(4) as $category)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center h-100 border-0 shadow-sm product-card">
                <div class="card-body p-4">
                    @if($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="img-fluid mb-3" style="height: 80px; object-fit: contain;">
                    @else
                    <i class="fas fa-leaf fa-3x text-success mb-3"></i>
                    @endif
                    <h5 class="card-title fw-semibold">{{ $category->name }}</h5>
                    <a href="{{ route('catalog', ['category' => $category->id]) }}" class="btn btn-outline-success btn-sm rounded-pill px-3">Смотреть</a>
                </div>
            </div>
        </div>
        @endforeach

        <div class="col-12 text-center mt-2">
            <a href="{{ route('catalog') }}" class="btn btn-success rounded-pill px-4">
                Смотреть все категории
            </a>
        </div>
    </div>

    <div class="row bg-light rounded-4 p-5 mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold">Почему выбирают нас</h2>
            <div class="underline mx-auto"></div>
        </div>
        <div class="col-md-4 text-center">
            <div class="feature-icon mb-3">
                <i class="fas fa-check-circle fa-4x text-success"></i>
            </div>
            <h5 class="fw-bold">Только качество</h5>
            <p class="text-muted">Мы лично проверяем каждую партию чая</p>
        </div>
        <div class="col-md-4 text-center">
            <div class="feature-icon mb-3">
                <i class="fas fa-truck fa-4x text-success"></i>
            </div>
            <h5 class="fw-bold">Быстрая доставка</h5>
            <p class="text-muted">Доставляем по всей России</p>
        </div>
        <div class="col-md-4 text-center">
            <div class="feature-icon mb-3">
                <i class="fas fa-gift fa-4x text-success"></i>
            </div>
            <h5 class="fw-bold">Подарки и скидки</h5>
            <p class="text-muted">Постоянным клиентам - приятные бонусы</p>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold">Что говорят наши клиенты</h2>
            <div class="underline mx-auto"></div>
        </div>
        @if($reviews->count() > 0)
        @foreach($reviews->take(3) as $review)
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="rating mb-3">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <=$review->rating)
                            <i class="fas fa-star text-warning"></i>
                            @else
                            <i class="far fa-star text-warning"></i>
                            @endif
                            @endfor
                    </div>
                    <p class="font-italic">"{{ Str::limit($review->comment, 100) }}"</p>
                    <h6 class="text-success mb-0">— {{ $review->user->name }}</h6>
                    <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
                </div>
            </div>
        </div>
        @endforeach
        @else
        <div class="col-12 text-center">
            <p class="text-muted">Пока нет отзывов. Будьте первым!</p>
        </div>
        @endif
    </div>

    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold">Наши контакты</h2>
            <div class="underline mx-auto"></div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i> Мы на карте</h5>
                </div>
                <div class="card-body p-0">
                    <iframe src="https://yandex.ru/map-widget/v1/?from=mapframe&indoorLevel=1&ll=61.448230%2C55.143246&mode=usermaps&pt=61.408590%2C55.168836&source=mapframe&um=constructor%3A1&utm_source=mapframe&z=16.76" width="100%" height="400" frameborder="1" allowfullscreen="true" style="position:relative;"></iframe>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-phone-alt me-2"></i> Контактная информация</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2"><i class="fas fa-map-marker-alt text-success me-2"></i> Адрес</h6>
                        <p class="text-muted mb-0">г. Челябинск, ул. Гагарина, 7</p>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2"><i class="fas fa-phone-alt text-success me-2"></i> Телефон</h6>
                        <p class="text-muted mb-0">+7 (900) 000-00-00</p>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2"><i class="fas fa-envelope text-success me-2"></i> Email</h6>
                        <p class="text-muted mb-0">info@tea-shop.ru</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold mb-2"><i class="fas fa-clock text-success me-2"></i> Режим работы</h6>
                        <p class="text-muted mb-1">Понедельник - Пятница: 9:00 - 21:00</p>
                        <p class="text-muted mb-1">Суббота: 10:00 - 20:00</p>
                        <p class="text-muted mb-0">Воскресенье: 10:00 - 18:00</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold">Новинки</h2>
            <div class="underline mx-auto"></div>
        </div>
        @foreach($products->take(4) as $product)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 border-0 shadow-sm product-card">
                @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                @else
                <div class="bg-light text-center py-5">
                    <i class="fas fa-leaf fa-3x text-success"></i>
                </div>
                @endif
                <div class="card-body">
                    <span class="badge bg-success mb-2 rounded-pill">{{ $product->category->name }}</span>
                    <h5 class="card-title fw-semibold">{{ $product->name }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($product->description, 60) }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 text-success fw-bold">{{ number_format($product->price, 0) }} ₽</span>
                        <a href="{{ route('product.show', $product->slug) }}" class="btn btn-sm btn-success rounded-pill px-3">Подробнее</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-envelope me-2"></i> Обратная связь</h5>
                </div>
                <div class="card-body p-4">
                    @if(session('feedback_success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('feedback_success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <form action="{{ route('feedback.send') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" placeholder="Ваше имя" value="{{ old('name') }}" required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" placeholder="Ваш Email" value="{{ old('email') }}" required>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control @error('message') is-invalid @enderror"
                                name="message" rows="4" placeholder="Ваше сообщение" required>{{ old('message') }}</textarea>
                            @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-success px-4 rounded-pill">Отправить сообщение</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .underline {
        width: 60px;
        height: 3px;
        background-color: #2e7d32;
    }

    .underline.mx-auto {
        margin-left: auto;
        margin-right: auto;
    }

    .feature-icon {
        transition: transform 0.3s ease;
    }

    .feature-icon:hover {
        transform: translateY(-5px);
    }

    .rounded-top-4 {
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
    }

    .rounded-4 {
        border-radius: 1rem;
    }
</style>
@endpush