@extends('layouts.app')

@section('title', 'Управление заказами')

@section('content')
<div class="container">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
        <h1>Управление заказами</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Назад в админ-панель</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Список заказов</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID заказа</th>
                            <th>Пользователь</th>
                            <th>Сумма</th>
                            <th>Способ получения</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</a></td>
                            <td>{{ $order->user->name }}<br><small class="text-muted">{{ $order->user->email }}</small></td>
                            <td>{{ number_format($order->total, 0) }} ₽</span></td>
                            <td>{{ $order->delivery_method == 'delivery' ? 'Доставка' : 'Самовывоз' }}</span></td>
                            <td>
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="d-inline" id="status-form-{{ $order->id }}">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-select form-select-sm" style="width: auto; display: inline-block;" onchange="document.getElementById('status-form-{{ $order->id }}').submit()">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Ожидает</option>
                                        <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>✅ Оплачен</option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>📦 Доставлен</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ Отменен</option>
                                    </select>
                                </form>
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('d.m.Y H:i') }}</span></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#orderModal{{ $order->id }}">
                                    <i class="fas fa-eye"></i> Детали
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteOrderModal{{ $order->id }}">
                                    <i class="fas fa-trash"></i> Удалить
                                </button>
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>

@foreach($orders as $order)
<div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Заказ #{{ $order->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Пользователь:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
                <p><strong>Бонусный счёт пользователя:</strong> {{ number_format($order->user->bonus_balance, 0) }} ₽</p>
                <p><strong>Дата заказа:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
                <p><strong>Способ получения:</strong> {{ $order->delivery_method == 'delivery' ? 'Доставка' : 'Самовывоз' }}</p>
                @if($order->address)
                <p><strong>Адрес доставки:</strong> {{ $order->address }}</p>
                @endif
                <p><strong>Способ оплаты:</strong> {{ $order->payment_method == 'card' ? 'Картой онлайн' : 'Наличными' }}</p>

                @if($order->promocode)
                <p><strong>Промокод:</strong> {{ $order->promocode }} (скидка {{ number_format($order->discount, 0) }} ₽)</p>
                @endif
                @if($order->bonus_used > 0)
                <p><strong>Использовано бонусов:</strong> {{ number_format($order->bonus_used, 0) }} ₽</p>
                @endif
                @if($order->bonus_earned > 0)
                <p><strong>Начислено бонусов:</strong> +{{ number_format($order->bonus_earned, 0) }} ₽</p>
                @endif

                <hr>
                <h6>Товары в заказе:</h6>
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
                            <th>{{ number_format($order->total + $order->discount + $order->bonus_used - ($order->delivery_method == 'delivery' ? 200 : 0), 0) }} ₽</th>
                        </tr>
                        @if($order->delivery_method == 'delivery')
                        <tr>
                            <th colspan="3" class="text-end">Доставка:</th>
                            <th>200 ₽</th>
                        </tr>
                        @endif
                        @if($order->discount > 0)
                        <tr>
                            <th colspan="3" class="text-end text-success">Скидка по промокоду:</th>
                            <th class="text-success">- {{ number_format($order->discount, 0) }} ₽</th>
                        </tr>
                        @endif
                        @if($order->bonus_used > 0)
                        <tr>
                            <th colspan="3" class="text-end text-success">Скидка по бонусам:</th>
                            <th class="text-success">- {{ number_format($order->bonus_used, 0) }} ₽</th>
                        </tr>
                        @endif
                        <tr class="table-active">
                            <th colspan="3" class="text-end">Итого к оплате:</th>
                            <th>{{ number_format($order->total, 0) }} ₽</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteOrderModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Вы уверены, что хотите удалить заказ <strong>#{{ $order->id }}</strong>?</p>
                <p class="text-muted small mb-0">Заказ будет удалён безвозвратно. Это действие нельзя отменить.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <form action="{{ route('admin.orders.delete', $order) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Да, удалить</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection