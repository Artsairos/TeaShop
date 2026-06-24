@extends('layouts.app')

@section('title', 'О нас')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item active" aria-current="page">О нас</li>
        </ol>
    </nav>

    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold text-success mb-3">О нашем магазине</h1>
            <div class="underline mx-auto mb-4"></div>
            <p class="lead text-muted">Чайный Мир - это место, где каждый найдет чай по своему вкусу.</p>
        </div>
    </div>

    <div class="row mb-5 align-items-center">
        <div class="col-md-6 mb-4">
            <img src="https://jz9czo0xs6.ru.scalesta-cdn.com/0KnJwPHNLsWlRMX86fB4hF1zrEE=/filters:format(webp)/https%3A%2F%2Fcomplexbar.ru%2Fimages%2Fblog%2F259%2Fgunfu_glavn.jpg" alt="Чайная церемония" class="img-fluid rounded-4 shadow-sm">
        </div>
        <div class="col-md-6">
            <h2 class="text-success mb-3"><i class="fas fa-history me-2"></i> История создания</h2>
            <p>Магазин "Чайный Мир" был основан в 2010 году группой энтузиастов, искренне влюбленных в чай. Всё началось с маленькой чайной лавки в центре Челябинска, где собирались ценители настоящего чая, чтобы поделиться своими впечатлениями и открыть для себя новые сорта.</p>
            <p>За 14 лет мы выросли из маленькой лавки в крупный онлайн-магазин с тысячами довольных клиентов по всей России. Мы остались верны своим принципам: только качественный чай, честные цены и индивидуальный подход к каждому клиенту.</p>
            <p>Сегодня "Чайный Мир" — это команда профессионалов, которые ежедневно работают над тем, чтобы каждый ваш чайный ритуал был особенным.</p>
        </div>
    </div>

    <div class="row mb-5 bg-light rounded-4 p-5">
        <div class="col-12 text-center mb-4">
            <h2 class="text-success">Мы на рынке уже 14 лет</h2>
            <div class="underline mx-auto"></div>
        </div>
        <div class="col-md-3 text-center mb-3">
            <div class="display-1 fw-bold text-success">14</div>
            <p class="text-muted">лет успешной работы</p>
        </div>
        <div class="col-md-3 text-center mb-3">
            <div class="display-1 fw-bold text-success">10k+</div>
            <p class="text-muted">довольных клиентов</p>
        </div>
        <div class="col-md-3 text-center mb-3">
            <div class="display-1 fw-bold text-success">150+</div>
            <p class="text-muted">сортов чая</p>
        </div>
        <div class="col-md-3 text-center mb-3">
            <div class="display-1 fw-bold text-success">10+</div>
            <p class="text-muted">стран-поставщиков</p>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="text-success">Как мы заботимся о качестве</h2>
            <div class="underline mx-auto"></div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm text-center p-4">
                <i class="fas fa-globe-asia fa-3x text-success mb-3"></i>
                <h5>Личный отбор</h5>
                <p class="text-muted">Мы лично посещаем чайные плантации в Китае, Индии, Японии и на Цейлоне, чтобы отобрать лучшие сорта.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm text-center p-4">
                <i class="fas fa-flask fa-3x text-success mb-3"></i>
                <h5>Лабораторный контроль</h5>
                <p class="text-muted">Каждая партия чая проходит проверку на наличие пестицидов, тяжелых металлов и других примесей.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm text-center p-4">
                <i class="fas fa-tasks fa-3x text-success mb-3"></i>
                <h5>Слепая дегустация</h5>
                <p class="text-muted">Перед поступлением в продажу каждый чай проходит слепую дегустацию нашей командой.</p>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="text-success">Откуда мы привозим чай</h2>
            <div class="underline mx-auto"></div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="https://flag-gimn.ru/wp-content/uploads/2021/10/scale_1200-1-1.jpg" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Китай">
                <div class="card-body text-center">
                    <h5>Китай</h5>
                    <p class="text-muted">Улуны, пуэры, зеленые чаи</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="https://ir.ozone.ru/s3/multimedia-9/c1000/6028143765.jpg" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Индия">
                <div class="card-body text-center">
                    <h5>Индия</h5>
                    <p class="text-muted">Ассам, Дарджилинг</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="https://img2.voenpro.ru/images/flag-yaponii-10.jpg" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Япония">
                <div class="card-body text-center">
                    <h5>Япония</h5>
                    <p class="text-muted">Сенча, Матча, Гёкуро</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="https://ir.ozone.ru/s3/multimedia-0/6145398384.jpg" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Шри-Ланка">
                <div class="card-body text-center">
                    <h5>Шри-Ланка</h5>
                    <p class="text-muted">Цейлонский чай</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="https://ir.ozone.ru/s3/multimedia-o/6028141944.jpg" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Кения">
                <div class="card-body text-center">
                    <h5>Кения</h5>
                    <p class="text-muted">Черные чаи</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="https://thumbs.dreamstime.com/b/none-35123147.jpg" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Непал">
                <div class="card-body text-center">
                    <h5>Непал</h5>
                    <p class="text-muted">Гималайские чаи</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row bg-success text-white rounded-4 p-5 text-center">
        <div class="col-12">
            <i class="fas fa-quote-left fa-3x mb-3 opacity-50"></i>
            <h3>Наша миссия — дарить людям радость от чаепития с лучшими сортами чая со всего мира.</h3>
            <p class="mt-3 opacity-75">Мы верим, что хороший чай способен изменить настроение, подарить тепло и уют, объединить близких за одним столом.</p>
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

    .rounded-4 {
        border-radius: 1rem;
    }
</style>
@endpush