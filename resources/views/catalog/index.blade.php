@extends('layouts.app')

@section('title', 'Каталог чая')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item active" aria-current="page">Каталог</li>
        </ol>
    </nav>

    <h1 class="mb-4">Каталог чая</h1>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Категории</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <a href="{{ route('catalog') }}" class="text-decoration-none {{ is_null(request('category')) ? 'text-success fw-bold' : 'text-dark' }}">
                            Все товары
                        </a>
                    </li>
                    @foreach($categories as $category)
                    <li class="list-group-item">
                        <a href="{{ route('catalog', ['category' => $category->id]) }}" class="text-decoration-none {{ request('category') == $category->id ? 'text-success fw-bold' : 'text-dark' }}">
                            {{ $category->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="col-md-9">
            @if($products->count() > 0)
            <div class="row">
                @foreach($products as $product)
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card h-100">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 180px; object-fit: cover;">
                        @else
                        <div class="bg-light text-center py-5">
                            <i class="fas fa-leaf fa-3x text-success"></i>
                        </div>
                        @endif
                        <div class="card-body">
                            <span class="badge bg-success mb-2">{{ $product->category->name }}</span>
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($product->description, 60) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <span class="h5 text-success fw-bold">{{ number_format($product->price, 0) }} ₽</span>
                                    @if($product->weight)
                                    <br><small class="text-muted">{{ $product->weight }}</small>
                                    @endif
                                </div>
                                <a href="{{ route('product.show', $product->slug) }}" class="btn btn-sm btn-success">Подробнее</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="alert alert-info text-center">
                Нет товаров в этой категории.
            </div>
            @endif
        </div>
    </div>
</div>
@endsection