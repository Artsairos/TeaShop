@extends('layouts.app')

@section('title', 'Мои заказы')

@section('content')
<div class="container">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item"><a href="{{ route('profile') }}">Мой профиль</a></li>
            <li class="breadcrumb-item active" aria-current="page">Мои заказы</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i> Меню</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('profile') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-id-card me-2"></i> Личные данные
                    </a>
                    <a href="{{ route('my-orders') }}" class="list-group-item list-group-item-action active bg-success text-white">
                        <i class="fas fa-box me-2"></i> Мои заказы
                    </a>
                    <a href="{{ route('favorites') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-heart me-2"></i> Избранное
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-box"></i> История заказов</h5>
                </div>
                <div class="card-body">
                    @if($orders->count() > 0)
                    @foreach($orders as $order)
                    @php
                    $subtotal = $order->items->sum(function($item) {
                    return $item->price * $item->quantity;
                    });
                    $deliveryPrice = $order->delivery_method == 'delivery' ? 200 : 0;
                    $promocodeDiscount = $order->discount ?? 0;
                    $bonusDiscount = $order->bonus_used ?? 0;
                    @endphp
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <div class="row align-items-center">
                                <div class="col">
                                    <strong>Заказ #{{ $order->id }}</strong>
                                    <small class="text-muted ms-2">{{ $order->created_at->format('d.m.Y H:i') }}</small>
                                </div>
                                <div class="col text-end">
                                    @if($order->status == 'pending')
                                    <span class="badge bg-warning">⏳ Ожидает оплаты</span>
                                    @elseif($order->status == 'paid')
                                    <span class="badge bg-success">✅ Оплачен</span>
                                    @elseif($order->status == 'delivered')
                                    <span class="badge bg-info">📦 Доставлен</span>
                                    @elseif($order->status == 'cancelled')
                                    <span class="badge bg-danger">❌ Отменен</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Товар</th>
                                            <th>Цена</th>
                                            <th>Кол-во</th>
                                            <th>Сумма</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                        <tr>
                                            <td>{{ $item->product_name }}</td>
                                            <td>{{ number_format($item->price, 0) }} ₽</span></td>
                                            <td>{{ $item->quantity }}</span></td>
                                            <td>{{ number_format($item->price * $item->quantity, 0) }} ₽</span></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-secondary">
                                            <th colspan="3" class="text-end">Сумма товаров:</th>
                                            <th>{{ number_format($subtotal, 0) }} ₽</th>
                                        </tr>
                                        @if($deliveryPrice > 0)
                                        <tr>
                                            <th colspan="3" class="text-end">Доставка:</th>
                                            <th>{{ number_format($deliveryPrice, 0) }} ₽</th>
                                        </tr>
                                        @endif
                                        @if($promocodeDiscount > 0)
                                        <tr class="text-success">
                                            <th colspan="3" class="text-end">Скидка по промокоду:</th>
                                            <th>- {{ number_format($promocodeDiscount, 0) }} ₽</th>
                                        </tr>
                                        @endif
                                        @if($bonusDiscount > 0)
                                        <tr class="text-success">
                                            <th colspan="3" class="text-end">Скидка по бонусам:</th>
                                            <th>- {{ number_format($bonusDiscount, 0) }} ₽</th>
                                        </tr>
                                        @endif
                                        <tr class="table-active">
                                            <th colspan="3" class="text-end">Итого к оплате:</th>
                                            <th class="text-success fw-bold">{{ number_format($order->total, 0) }} ₽</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="row mt-2">
                                <div class="col-sm-6">
                                    @if($order->delivery_date)
                                    <small class="text-muted">
                                        <strong>Дата доставки:</strong> {{ date('d.m.Y', strtotime($order->delivery_date)) }}
                                    </small>
                                    @endif
                                    <small class="text-muted d-block">
                                        <strong>Способ получения:</strong>
                                        {{ $order->delivery_method == 'delivery' ? 'Доставка' : 'Самовывоз' }}
                                        @if($order->address)
                                        <br><strong>Адрес:</strong> {{ $order->address }}
                                        @endif
                                    </small>
                                </div>
                                <div class="col-sm-6 text-end">
                                    <small class="text-muted d-block">
                                        <strong>Оплата:</strong>
                                        {{ $order->payment_method == 'card' ? 'Картой онлайн' : 'Наличными' }}
                                    </small>
                                    @if($order->promocode)
                                    <small class="text-muted d-block">
                                        <strong>Промокод:</strong> {{ $order->promocode }}
                                    </small>
                                    @endif

                                    @if($order->status == 'paid' && $order->bonus_earned > 0)
                                    <small class="text-success d-block mt-1">
                                        <i class="fas fa-check-circle"></i> Бонусы за этот заказ начислены: +{{ number_format($order->bonus_earned, 0) }} ₽
                                    </small>
                                    @elseif($order->status == 'paid' && $order->bonus_used > 0 && $order->bonus_earned == 0)
                                    <small class="text-muted d-block mt-1">
                                        <i class="fas fa-info-circle"></i> Бонусы за этот заказ не начислены, так как вы использовали бонусы при оплате
                                    </small>
                                    @elseif($order->status == 'pending' && $order->bonus_earned > 0 && $order->bonus_used == 0)
                                    <small class="text-muted d-block mt-1">
                                        <i class="fas fa-clock"></i> Бонусы будут начислены после оплаты заказа: +{{ number_format($order->bonus_earned, 0) }} ₽
                                    </small>
                                    @elseif($order->status == 'pending' && $order->bonus_used > 0)
                                    <small class="text-muted d-block mt-1">
                                        <i class="fas fa-info-circle"></i> Бонусы за этот заказ не начисляются, так как вы использовали бонусы при оплате
                                    </small>
                                    @endif
                                </div>
                            </div>

                            @if($order->status == 'pending')
                            <div class="mt-3">
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $order->id }}">
                                    <i class="fas fa-times"></i> Отменить заказ
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="modal fade" id="cancelModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">Подтверждение отмены</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Вы уверены, что хотите отменить заказ <strong>#{{ $order->id }}</strong>?</p>
                                    <p class="text-muted small mb-0">Товары вернутся на склад.</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                    <form action="{{ route('order.cancel', $order) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-danger">Да, отменить</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="d-flex justify-content-center mt-4">
                        {{ $orders->links() }}
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                        <h5>У вас пока нет заказов</h5>
                        <a href="{{ route('catalog') }}" class="btn btn-success mt-3">Перейти в каталог</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .rounded-top-4 {
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
    }

    .list-group-item.active {
        background-color: #2e7d32 !important;
        border-color: #2e7d32 !important;
    }
</style>
@endpush