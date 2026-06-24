@extends('layouts.app')

@section('title', 'Админ панель')

@section('content')
<div class="container">
    <h1 class="mb-4">Админ панель</h1>

    <div class="row">
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.users') }}" class="text-decoration-none">
                <div class="card text-white bg-primary h-100 text-center p-3 transition-card">
                    <div class="card-body">
                        <h5 class="card-title">Пользователи</h5>
                        <h2>{{ $usersCount }}</h2>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.orders') }}" class="text-decoration-none">
                <div class="card text-white bg-success h-100 text-center p-3 transition-card">
                    <div class="card-body">
                        <h5 class="card-title">Заказы</h5>
                        <h2>{{ $ordersCount }}</h2>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.categories') }}" class="text-decoration-none">
                <div class="card text-dark bg-warning h-100 text-center p-3 transition-card">
                    <div class="card-body">
                        <h5 class="card-title">Категории</h5>
                        <h2>{{ \App\Models\Category::count() }}</h2>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.products') }}" class="text-decoration-none">
                <div class="card text-white bg-info h-100 text-center p-3 transition-card">
                    <div class="card-body">
                        <h5 class="card-title">Товары</h5>
                        <h2>{{ $productsCount }}</h2>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.posts') }}" class="text-decoration-none">
                <div class="card text-white bg-secondary h-100 text-center p-3 transition-card">
                    <div class="card-body">
                        <h5 class="card-title">Блог</h5>
                        <h2>{{ \App\Models\Post::count() }}</h2>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.sliders') }}" class="text-decoration-none">
                <div class="card text-white bg-dark h-100 text-center p-3 transition-card">
                    <div class="card-body">
                        <h5 class="card-title">Слайдер</h5>
                        <h2>{{ \App\Models\Slider::count() }}</h2>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.feedback') }}" class="text-decoration-none">
                <div class="card text-white bg-info h-100 text-center p-3 transition-card">
                    <div class="card-body">
                        <h5 class="card-title">Обратная связь</h5>
                        <h2>{{ \App\Models\Feedback::count() }}</h2>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.reviews') }}" class="text-decoration-none">
                <div class="card text-white bg-warning h-100 text-center p-3 transition-card">
                    <div class="card-body">
                        <h5 class="card-title">Отзывы</h5>
                        <h2>{{ \App\Models\Review::count() }}</h2>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.promocodes') }}" class="text-decoration-none">
                <div class="card text-white h-100 text-center p-3 transition-card" style="background-color: #6f42c1;">
                    <div class="card-body">
                        <h5 class="card-title">Промокоды</h5>
                        <h2>{{ \App\Models\Promocode::count() }}</h2>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="card mt-4 shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i> Топ-5 самых продаваемых товаров</h5>
        </div>
        <div class="card-body">
            @if($topProducts->count() > 0)
            <div class="table-responsive">
                <table class="table table-borderless">
                    <tbody>
                        @foreach($topProducts as $product)
                        @php
                        $percent = ($product->total_quantity / $maxQuantity) * 100;
                        @endphp
                        <tr>
                            <td style="width: 30%;">
                                <strong>{{ $product->product_name }}</strong>
                                <small class="text-muted d-block">{{ $product->total_quantity }} шт.</small>
                            </td>
                            <td style="width: 70%;">
                                <div class="progress" style="height: 30px; border-radius: 8px;">
                                    <div class="progress-bar bg-success d-flex align-items-center justify-content-end pe-3"
                                        role="progressbar"
                                        style="width: {{ $percent }}%;">
                                        @if($percent > 15)
                                        <span class="fw-bold text-white">{{ round($percent) }}%</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-chart-simple fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-0">Пока нет данных о продажах</p>
            </div>
            @endif
        </div>
    </div>

    <div class="card mt-4 shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-clock me-2"></i> Последние заказы</h5>
        </div>
        <div class="card-body">
            @if($recentOrders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Дата</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders') }}">#{{ $order->id }}</a></td>
                            <td>{{ $order->user->name }}</a></td>
                            <td>{{ number_format($order->total, 0) }} ₽</span></td>
                            <td>
                                @if($order->status == 'pending') <span class="badge bg-warning">Ожидает</span>
                                @elseif($order->status == 'paid') <span class="badge bg-success">Оплачен</span>
                                @elseif($order->status == 'delivered') <span class="badge bg-info">Доставлен</span>
                                @else <span class="badge bg-danger">Отменен</span>
                                @endif
                                </span></td>
                            <td>{{ $order->created_at->format('d.m.Y') }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted text-center py-3 mb-0">Пока нет заказов</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .transition-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
    }

    .transition-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    a .card {
        color: inherit;
    }

    .progress {
        background-color: #e9ecef;
        overflow: hidden;
    }

    .progress-bar {
        transition: width 0.5s ease;
        font-size: 12px;
        font-weight: 500;
    }
</style>
@endpush