@extends('layouts.app')

@section('title', 'Мой профиль')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item active" aria-current="page">Мой профиль</li>
        </ol>
    </nav>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-1"></i> <strong>Ошибка!</strong>
        @foreach($errors->all() as $error)
        {{ $error }}{{ !$loop->last ? '. ' : '' }}
        @endforeach
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i> Меню</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('profile') }}" class="list-group-item list-group-item-action active bg-success text-white">
                        <i class="fas fa-id-card me-2"></i> Личные данные
                    </a>
                    <a href="{{ route('my-orders') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-box me-2"></i> Мои заказы
                    </a>
                    <a href="{{ route('favorites') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-heart me-2"></i> Избранное
                    </a>
                    <a href="#" class="list-group-item list-group-item-action text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i> Выйти
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-warning text-dark border-0 rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-gift me-2"></i> Бонусный счёт</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted">Ваш баланс:</span>
                            <span class="h3 text-success ms-2">{{ number_format($user->bonus_balance, 0) }} ₽</span>
                        </div>
                        <i class="fas fa-coins fa-3x text-warning"></i>
                    </div>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle"></i> Бонусы начисляются за покупки (5% от суммы заказа).
                        Можно использовать до 10% от стоимости нового заказа.
                    </small>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-id-card me-2"></i> Личные данные</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Имя</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Телефон</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                            @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Адрес доставки</label>
                            <textarea class="form-control @error('address') is-invalid @enderror"
                                id="address" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <h6 class="mb-3"><i class="fas fa-key text-success me-2"></i> Смена пароля</h6>
                        <p class="text-muted small mb-3">Заполните только если хотите изменить пароль</p>

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Текущий пароль</label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                id="current_password" name="current_password" placeholder="Введите текущий пароль">
                            @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Новый пароль</label>
                            <input type="password" class="form-control @error('new_password') is-invalid @enderror"
                                id="new_password" name="new_password" placeholder="Введите новый пароль (минимум 6 символов)">
                            @error('new_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">Подтверждение нового пароля</label>
                            <input type="password" class="form-control" id="new_password_confirmation"
                                name="new_password_confirmation" placeholder="Повторите новый пароль">
                        </div>

                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save me-2"></i> Сохранить изменения
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i> Последние заказы</h5>
                </div>
                <div class="card-body p-4">
                    @if(isset($orders) && $orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>№ заказа</th>
                                    <th>Дата</th>
                                    <th>Сумма</th>
                                    <th>Статус</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td><a href="{{ route('my-orders') }}">#{{ $order->id }}</a></td>
                                    <td>{{ $order->created_at->format('d.m.Y') }}</td>
                                    <td>{{ number_format($order->total, 0) }} ₽</span></td>
                                    <td>
                                        @if($order->status == 'pending')
                                        <span class="badge bg-warning">⏳ Ожидает</span>
                                        @elseif($order->status == 'paid')
                                        <span class="badge bg-success">✅ Оплачен</span>
                                        @elseif($order->status == 'delivered')
                                        <span class="badge bg-info">📦 Доставлен</span>
                                        @elseif($order->status == 'cancelled')
                                        <span class="badge bg-danger">❌ Отменен</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end mt-3">
                        <a href="{{ route('my-orders') }}" class="btn btn-outline-success btn-sm">
                            Все заказы <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    @else
                    <p class="text-muted text-center mb-0">У вас пока нет заказов</p>
                    <div class="text-center mt-3">
                        <a href="{{ route('catalog') }}" class="btn btn-success btn-sm">Перейти в каталог</a>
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