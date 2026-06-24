@extends('layouts.app')

@section('title', 'Избранное')

@section('content')
<div class="container">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item"><a href="{{ route('profile') }}">Мой профиль</a></li>
            <li class="breadcrumb-item active" aria-current="page">Избранное</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="list-group">
                <a href="{{ route('profile') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-user"></i> Личные данные
                </a>
                <a href="{{ route('my-orders') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-box"></i> Мои заказы
                </a>
                <a href="{{ route('favorites') }}" class="list-group-item list-group-item-action active bg-success">
                    <i class="fas fa-heart"></i> Избранное
                </a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-heart"></i> Избранные товары</h5>
                </div>
                <div class="card-body">
                    @if($favorites->count() > 0)
                    <div class="row">
                        @foreach($favorites as $favorite)
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $favorite->product->name }}</h5>
                                    <p class="card-text text-muted small">{{ Str::limit($favorite->product->description, 80) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="h5 text-success">{{ number_format($favorite->product->price, 0) }} ₽</span>
                                        <div>
                                            <a href="{{ route('product.show', $favorite->product->slug) }}" class="btn btn-sm btn-outline-success">Смотреть</a>
                                            <form action="{{ route('favorites.remove', $favorite->product_id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-heart-broken fa-4x text-muted mb-3"></i>
                        <h5>У вас пока нет избранных товаров</h5>
                        <a href="{{ route('catalog') }}" class="btn btn-success mt-3">Перейти в каталог</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection