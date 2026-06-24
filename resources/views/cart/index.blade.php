@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
@php
$subtotal = $subtotal ?? 0;
$discount = $discount ?? 0;
$bonusDiscount = $bonusDiscount ?? 0;
$total = $total ?? $subtotal;
$maxBonusUse = $maxBonusUse ?? 0;
$appliedPromocode = $appliedPromocode ?? null;
$useBonus = $useBonus ?? false;
@endphp

<div class="container">
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Каталог</a></li>
            <li class="breadcrumb-item active" aria-current="page">Корзина</li>
        </ol>
    </nav>

    <h1 class="mb-4">Корзина</h1>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($cartItems->count() > 0)
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    @foreach($cartItems as $item)
                    <div class="row mb-3 pb-3 border-bottom align-items-center" id="cart-row-{{ $item->id }}">
                        <!-- АДАПТИВНАЯ ВЁРСТКА СТРОКИ ТОВАРА -->
                        <div class="col-12 col-sm-5 mb-2 mb-sm-0">
                            <div class="d-flex align-items-center gap-3">
                                @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
                                @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-leaf text-success"></i>
                                </div>
                                @endif
                                <h5 class="mb-0" style="font-size: 0.95rem;">{{ $item->product->name }}</h5>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3 mb-2 mb-sm-0">
                            <div class="input-group input-group-sm" style="width: 100px;">
                                <button class="btn btn-outline-secondary decrement" type="button" data-item-id="{{ $item->id }}">−</button>
                                <span class="form-control text-center quantity-display" style="background-color: #f8f9fa;" id="quantity-{{ $item->id }}">{{ $item->quantity }}</span>
                                <button class="btn btn-outline-secondary increment" type="button" data-item-id="{{ $item->id }}" data-max="{{ $item->product->quantity }}">+</button>
                            </div>
                        </div>
                        <div class="col-4 col-sm-2 mb-2 mb-sm-0">
                            <span class="h6 product-price" data-price="{{ $item->product->price }}">{{ number_format($item->product->price, 0) }} ₽</span>
                            <span class="text-muted" id="total-multiply-{{ $item->id }}">× {{ $item->quantity }}</span>
                        </div>
                        <div class="col-2 col-sm-2 text-end">
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#removeModal{{ $item->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <div class="modal fade" id="removeModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">Подтверждение удаления</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Вы уверены, что хотите удалить товар <strong>{{ $item->product->name }}</strong> из корзины?</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                    <button type="button" class="btn btn-danger confirm-remove" data-item-id="{{ $item->id }}" data-remove-url="{{ route('cart.remove', $item) }}">
                                        Да, удалить
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Оформление заказа</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        @if($appliedPromocode)
                        <div class="alert alert-success mb-2">
                            <i class="fas fa-check-circle"></i> Промокод <strong>{{ $appliedPromocode->code }}</strong> применён! Скидка {{ $appliedPromocode->discount }}% ({{ number_format($discount, 0) }} ₽)
                            <form action="{{ route('cart.remove_promocode') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-link text-danger p-0 ms-2">Удалить</button>
                            </form>
                        </div>
                        @else
                        <form action="{{ route('cart.apply_promocode') }}" method="POST" class="input-group">
                            @csrf
                            <input type="text" name="promocode" class="form-control" placeholder="Введите промокод" style="text-transform: uppercase;">
                            <button type="submit" class="btn btn-outline-success">Применить</button>
                        </form>
                        @endif
                    </div>

                    @auth
                    @php
                    $user = Auth::user();
                    $maxBonusFromSubtotal = floor($subtotal * 0.1);
                    $calculatedMaxBonus = min($maxBonusFromSubtotal, $user->bonus_balance);
                    @endphp
                    @if($user->bonus_balance > 0)
                    <div class="mb-3">
                        <div class="card bg-light">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span><i class="fas fa-gift text-warning"></i> Ваши бонусы:</span>
                                    <strong class="text-success">{{ number_format($user->bonus_balance, 0) }} ₽</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Максимум для оплаты:</span>
                                    <strong>{{ number_format($calculatedMaxBonus, 0) }} ₽</strong>
                                </div>
                                <small class="text-muted">
                                    Бонусы начисляются за покупки (5% от суммы), но только если вы НЕ используете бонусы в этом заказе.
                                    Можно использовать до 10% от стоимости заказа.
                                </small>

                                @if(session('use_bonus'))
                                <div class="alert alert-success mt-2 mb-0 small">
                                    <i class="fas fa-check-circle"></i> Бонусы применены! Скидка {{ number_format(session('bonus_amount', 0), 0) }} ₽
                                    <form action="{{ route('cart.apply_bonuses') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="use_bonus" value="0">
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0 ms-2">Отменить</button>
                                    </form>
                                </div>
                                @elseif($calculatedMaxBonus > 0)
                                <form action="{{ route('cart.apply_bonuses') }}" method="POST" class="mt-2">
                                    @csrf
                                    <input type="hidden" name="use_bonus" value="1">
                                    <button type="submit" class="btn btn-sm btn-outline-success w-100">
                                        <i class="fas fa-gift"></i> Применить бонусы (до {{ number_format($calculatedMaxBonus, 0) }} ₽)
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                    @endauth

                    <div class="mb-3 pt-2 border-top">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Сумма товаров:</span>
                            <span id="cart-subtotal">{{ number_format($subtotal, 0) }} ₽</span>
                        </div>
                        @if($discount > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Скидка по промокоду:</span>
                            <span id="cart-discount">- {{ number_format($discount, 0) }} ₽</span>
                        </div>
                        @endif
                        @if($bonusDiscount > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Скидка по бонусам:</span>
                            <span id="cart-bonus">- {{ number_format($bonusDiscount, 0) }} ₽</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mt-2 pt-2 border-top">
                            <strong class="h6">Товаров в корзине:</strong>
                            <strong class="h5 text-success" id="cart-items-count">{{ $cartItems->sum('quantity') }} шт.</strong>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <strong class="h6">Итого к оплате (без доставки):</strong>
                            <strong class="h5 text-success" id="cart-total">{{ number_format($total, 0) }} ₽</strong>
                        </div>
                        <small class="text-muted">Доставка оплачивается отдельно при оформлении</small>
                    </div>

                    <!-- ===== АВТОРИЗОВАННЫЙ ПОЛЬЗОВАТЕЛЬ: форма оформления заказа ===== -->
                    @auth
                    <form action="{{ route('checkout') }}" method="POST" id="checkout-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Способ получения</label>
                            <select name="delivery_method" class="form-select" id="delivery_method" required>
                                <option value="pickup">Самовывоз (бесплатно)</option>
                                <option value="delivery">Доставка (200 ₽)</option>
                            </select>
                        </div>
                        <div class="mb-3" id="address_block" style="display: none;">
                            <label for="address" class="form-label">Адрес доставки</label>
                            <textarea name="address" id="address" class="form-control" rows="2" placeholder="г. Челябинск, ул. Гагарина, 7"></textarea>
                        </div>
                        <div class="mb-3" id="date_block" style="display: none;">
                            <label for="delivery_date" class="form-label">Дата доставки</label>
                            <input type="date" name="delivery_date" id="delivery_date" class="form-control"
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                max="{{ date('Y-m-d', strtotime('+14 days')) }}">
                            <small class="text-muted">Выберите удобную дату (от завтра до 14 дней)</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Способ оплаты</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="card">Банковская карта онлайн</option>
                                <option value="cash">Наличными при получении</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check-circle"></i> Оформить заказ
                        </button>
                    </form>
                    @else
                    <!-- ===== НЕАВТОРИЗОВАННЫЙ ПОЛЬЗОВАТЕЛЬ: ссылка на вход/регистрацию ===== -->
                    <div class="alert alert-warning text-center mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        Для оформления заказа необходимо
                        <a href="{{ route('login') }}" class="alert-link fw-bold">войти</a>
                        или
                        <a href="{{ route('register') }}" class="alert-link fw-bold">зарегистрироваться</a>.
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
        <h3>Корзина пуста</h3>
        <p class="text-muted">Добавьте товары в корзину, чтобы продолжить</p>
        <a href="{{ route('catalog') }}" class="btn btn-success">Перейти в каталог</a>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    let isUpdating = false;

    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function updateHeaderCartCount(count) {
            const cartBadge = document.getElementById('cart-badge');
            if (cartBadge) {
                if (count > 0) {
                    cartBadge.textContent = count;
                    cartBadge.style.display = 'inline-block';
                } else {
                    cartBadge.style.display = 'none';
                }
            }
        }

        async function updateQuantity(itemId, quantity, button) {
            if (isUpdating) return false;
            isUpdating = true;

            if (button) button.disabled = true;

            try {
                const response = await fetch(`/cart/update/${itemId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        quantity: quantity
                    })
                });

                const data = await response.json();

                if (data.success) {
                    document.getElementById(`quantity-${itemId}`).innerText = quantity;
                    document.getElementById(`total-multiply-${itemId}`).innerText = `× ${quantity}`;

                    const subtotalElement = document.getElementById('cart-subtotal');
                    if (subtotalElement && data.subtotal !== undefined) {
                        subtotalElement.innerText = data.subtotal.toLocaleString() + ' ₽';
                    }

                    const totalElement = document.getElementById('cart-total');
                    if (totalElement && data.total !== undefined) {
                        totalElement.innerText = data.total.toLocaleString() + ' ₽';
                    }

                    const itemsCountElement = document.getElementById('cart-items-count');
                    if (itemsCountElement && data.cart_count !== undefined) {
                        itemsCountElement.innerText = data.cart_count + ' шт.';
                    }

                    if (data.discount !== undefined) {
                        const discountElement = document.getElementById('cart-discount');
                        if (discountElement) {
                            discountElement.innerText = `- ${data.discount.toLocaleString()} ₽`;
                        }
                    }

                    if (data.bonus_discount !== undefined) {
                        const bonusElement = document.getElementById('cart-bonus');
                        if (bonusElement) {
                            bonusElement.innerText = `- ${data.bonus_discount.toLocaleString()} ₽`;
                        }
                    }

                    if (data.cart_count !== undefined) {
                        updateHeaderCartCount(data.cart_count);
                    }

                    isUpdating = false;
                    if (button) button.disabled = false;
                    return true;
                } else {
                    alert(data.message || 'Ошибка обновления');
                    location.reload();
                    return false;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Произошла ошибка при обновлении корзины');
                location.reload();
                return false;
            }
        }

        document.querySelectorAll('.increment').forEach(button => {
            button.addEventListener('click', async function() {
                if (this.disabled) return;

                const itemId = this.dataset.itemId;
                const display = this.parentElement.querySelector('.quantity-display');
                let currentValue = parseInt(display.innerText);
                const max = parseInt(this.getAttribute('data-max'));

                if (currentValue < max) {
                    const newValue = currentValue + 1;
                    display.innerText = newValue;
                    await updateQuantity(itemId, newValue, this);
                }
            });
        });

        document.querySelectorAll('.decrement').forEach(button => {
            button.addEventListener('click', async function() {
                if (this.disabled) return;

                const itemId = this.dataset.itemId;
                const display = this.parentElement.querySelector('.quantity-display');
                let currentValue = parseInt(display.innerText);

                if (currentValue > 1) {
                    const newValue = currentValue - 1;
                    display.innerText = newValue;
                    await updateQuantity(itemId, newValue, this);
                }
            });
        });

        document.querySelectorAll('.confirm-remove').forEach(button => {
            button.addEventListener('click', async function(e) {
                e.preventDefault();

                const itemId = this.getAttribute('data-item-id');
                const removeUrl = this.getAttribute('data-remove-url');
                const row = document.getElementById(`cart-row-${itemId}`);
                const modalElement = document.getElementById(`removeModal${itemId}`);
                const modal = bootstrap.Modal.getInstance(modalElement);

                try {
                    const response = await fetch(removeUrl, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        if (modal) modal.hide();
                        if (row) row.remove();

                        const cartTotalElement = document.getElementById('cart-total');
                        if (cartTotalElement && data.total !== undefined) {
                            cartTotalElement.innerText = data.total.toLocaleString() + ' ₽';
                        }

                        const cartItemsCountElement = document.getElementById('cart-items-count');
                        if (cartItemsCountElement && data.cart_count !== undefined) {
                            cartItemsCountElement.innerText = data.cart_count + ' шт.';
                        }

                        if (data.cart_count !== undefined) {
                            updateHeaderCartCount(data.cart_count);
                        }

                        if (data.cart_count === 0) {
                            location.reload();
                        }
                    } else {
                        alert(data.message || 'Ошибка при удалении товара');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Произошла ошибка при удалении товара');
                }
            });
        });

        const deliveryMethod = document.getElementById('delivery_method');
        const addressBlock = document.getElementById('address_block');
        const dateBlock = document.getElementById('date_block');

        if (deliveryMethod) {
            deliveryMethod.addEventListener('change', function() {
                if (this.value === 'delivery') {
                    addressBlock.style.display = 'block';
                    dateBlock.style.display = 'block';
                } else {
                    addressBlock.style.display = 'none';
                    dateBlock.style.display = 'none';
                }
            });

            if (deliveryMethod.value === 'delivery') {
                addressBlock.style.display = 'block';
                dateBlock.style.display = 'block';
            }
        }
    });
</script>
@endpush