@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item active" aria-current="page">Контакты</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4 fw-bold text-success">Контакты</h1>
            <div class="underline mx-auto"></div>
            <p class="lead text-muted mt-3">Мы всегда рады помочь вам с выбором чая</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-address-card me-2"></i> Наши реквизиты</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h6 class="text-success"><i class="fas fa-map-marker-alt me-2"></i> Адрес</h6>
                        <p class="text-muted mb-0">г. Челябинск, ул. Гагарина, 7</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-success"><i class="fas fa-phone me-2"></i> Телефон</h6>
                        <p class="text-muted mb-0">+7 (900) 000-00-00</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-success"><i class="fas fa-envelope me-2"></i> Email</h6>
                        <p class="text-muted mb-0">info@tea-shop.ru — общие вопросы<br>orders@tea-shop.ru — заказы<br>wholesale@tea-shop.ru — опт</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-success"><i class="fas fa-clock me-2"></i> Режим работы</h6>
                        <p class="text-muted mb-0">Понедельник — Пятница: 9:00 — 21:00<br>Суббота: 10:00 — 20:00<br>Воскресенье: 10:00 — 18:00</p>
                    </div>

                    <div>
                        <h6 class="text-success"><i class="fas fa-share-alt me-2"></i> Мы в соцсетях</h6>
                        <div class="mt-2">
                            <a href="https://vk.com/" class="btn btn-outline-success btn-sm rounded-circle me-2"><i class="fab fa-vk"></i></a>
                            <a href="https://ok.ru/" class="btn btn-outline-success btn-sm rounded-circle"><i class="fab fa-odnoklassniki"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-map-marked-alt me-2"></i> Схема проезда</h5>
                </div>
                <div class="card-body p-0">
                    <iframe
                        src="https://yandex.ru/map-widget/v1/?um=constructor%3A1&source=constructor&ll=61.408590%2C55.168836&z=17"
                        width="100%"
                        height="450"
                        style="border:0; border-radius: 0 0 1rem 1rem;"
                        frameborder="0">
                    </iframe>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100">
                <i class="fas fa-walking fa-3x text-success mb-3"></i>
                <h5>Пешком</h5>
                <p class="text-muted">От остановки "Гагарина" 5 минут пешком. Ориентир — вывеска "Чайный Мир".</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100">
                <i class="fas fa-bus fa-3x text-success mb-3"></i>
                <h5>Общественный транспорт</h5>
                <p class="text-muted">Остановка "Гагарина" — маршруты № 10, 25, 42, 67, 101.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm text-center p-4 h-100">
                <i class="fas fa-car fa-3x text-success mb-3"></i>
                <h5>Автомобиль</h5>
                <p class="text-muted">Бесплатная парковка для клиентов на 15 минут.</p>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i> Реквизиты компании</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>ИП Иванов Иван Иванович</strong></p>
                            <p class="mb-1"><strong>ИНН:</strong> 1234567890</p>
                            <p class="mb-1"><strong>ОГРНИП:</strong> 123456789012345</p>
                            <p class="mb-1"><strong>КПП:</strong> 123456789</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Расчетный счет:</strong> 12345678901234567890</p>
                            <p class="mb-1"><strong>Банк:</strong> АО "Чайный Банк"</p>
                            <p class="mb-1"><strong>БИК:</strong> 123456789</p>
                            <p class="mb-1"><strong>Корр. счет:</strong> 12345678901234567890</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .underline {
        width: 80px;
        height: 3px;
        background-color: #2e7d32;
        margin-top: -5px;
    }

    .rounded-top-4 {
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
    }

    .btn-outline-success {
        width: 40px;
        height: 40px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endpush