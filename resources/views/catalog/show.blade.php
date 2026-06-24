@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="mt-3">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('catalog') }}" class="btn btn-outline-secondary">
            ← Назад
        </a>
    </div>

    <nav aria-label="breadcrumb" class="mt-2">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Каталог</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog', ['category' => $product->category_id]) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row mt-4">
        <div class="col-md-5">
            <div class="card">
                <div class="card-body text-center bg-light" style="min-height: 300px;">
                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid" style="max-height: 300px; width: 100%; object-fit: contain;">
                    @else
                    <i class="fas fa-leaf fa-5x text-success"></i>
                    <p class="text-muted mt-3">Изображение чая</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <h1>{{ $product->name }}</h1>
            <p class="text-muted">{{ $product->category->name }}</p>

            <div class="row mt-3">
                <div class="col-6">
                    <h3 class="text-success">{{ number_format($product->price, 0) }} ₽</h3>
                    @if($product->weight)
                    <p class="text-muted"><i class="fas fa-weight-hanging"></i> {{ $product->weight }}</p>
                    @endif
                </div>

                <div class="col-6 text-end">
                    @auth
                    <form action="{{ route('favorites.add', $product->id) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="far fa-heart"></i> В избранное
                        </button>
                    </form>
                    @endauth
                    @if($product->quantity > 0)
                    <span class="badge bg-success fs-6">В наличии: {{ $product->quantity }} шт.</span>
                    @else
                    <span class="badge bg-danger fs-6">Нет в наличии</span>
                    @endif
                </div>
            </div>

            <div class="mt-3">
                <p class="text-muted small">{{ $product->description }}</p>
            </div>

            <div class="mt-4">
                @if($product->quantity > 0)
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <div class="row g-2">
                        <div class="col-4">
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->quantity }}" class="form-control">
                        </div>
                        <div class="col-8">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-shopping-cart"></i> В корзину
                            </button>
                        </div>
                    </div>
                </form>
                @else
                <button class="btn btn-secondary w-100" disabled>
                    <i class="fas fa-ban"></i> Нет в наличии
                </button>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-3">
        <p class="text-muted">{{ $product->description }}</p>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <h4>Описание</h4>
            <div class="card">
                <div class="card-body">
                    <p>{{ $product->description }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($similarProducts->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h4>Похожие товары</h4>
        </div>
        @foreach($similarProducts as $similar)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $similar->name }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($similar->description, 50) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 text-success">{{ number_format($similar->price, 0) }} ₽</span>
                        <a href="{{ route('product.show', $similar->slug) }}" class="btn btn-sm btn-outline-success">Смотреть</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <div class="row mt-5">
        <div class="col-12">
            <h4>Отзывы покупателей</h4>

            @php
            $approvedReviews = $reviews ?? collect();
            $totalReviews = $approvedReviews->count();
            @endphp

            @if($totalReviews > 0)
            @php
            $avgRating = $approvedReviews->avg('rating');
            $ratingCounts = [
            5 => $approvedReviews->where('rating', 5)->count(),
            4 => $approvedReviews->where('rating', 4)->count(),
            3 => $approvedReviews->where('rating', 3)->count(),
            2 => $approvedReviews->where('rating', 2)->count(),
            1 => $approvedReviews->where('rating', 1)->count(),
            ];
            @endphp
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-center mb-3 mb-md-0">
                            <div class="display-4 fw-bold text-success">{{ number_format($avgRating, 1) }}</div>
                            <div class="rating mb-1">
                                @php
                                $fullStars = floor($avgRating);
                                $halfStar = ($avgRating - $fullStars) >= 0.5;
                                @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <=$fullStars)
                                    <i class="fas fa-star text-warning"></i>
                                    @elseif($halfStar && $i == $fullStars + 1)
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                    @else
                                    <i class="far fa-star text-warning"></i>
                                    @endif
                                    @endfor
                            </div>
                            <div class="text-muted small">На основе {{ $totalReviews }} {{ trans_choice('отзыва|отзывов|отзывов', $totalReviews) }}</div>
                        </div>
                        <div class="col-md-8">
                            @for($rating = 5; $rating >= 1; $rating--)
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2" style="width: 50px;">
                                    <span class="small">{{ $rating }} <i class="fas fa-star text-warning fa-xs"></i></span>
                                </div>
                                <div class="flex-grow-1 me-2">
                                    <div class="progress" style="height: 6px;">
                                        @php
                                        $percent = $totalReviews > 0 ? ($ratingCounts[$rating] / $totalReviews) * 100 : 0;
                                        @endphp
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percent }}%;"></div>
                                    </div>
                                </div>
                                <div class="text-muted small" style="width: 35px;">
                                    {{ $ratingCounts[$rating] }}
                                </div>
                            </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @auth
            <div class="card mt-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Оставить отзыв</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('review.store', $product) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Оценка</label>
                            <div class="rating-input">
                                <div class="btn-group" role="group">
                                    @for($i = 1; $i <= 5; $i++)
                                        <input type="radio" class="btn-check" name="rating" id="rating{{ $i }}" value="{{ $i }}" autocomplete="off" required>
                                        <label class="btn btn-outline-warning" for="rating{{ $i }}">{{ $i }} ★</label>
                                        @endfor
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="comment" class="form-label">Ваш отзыв</label>
                            <textarea class="form-control" id="comment" name="comment" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Отправить отзыв</button>
                    </form>
                </div>
            </div>
            @else
            <div class="alert alert-secondary mt-4">
                <a href="{{ route('login') }}">Войдите</a>, чтобы оставить отзыв
            </div>
            @endauth

            @if($totalReviews > 0)
            <div class="mt-4">
                @foreach($approvedReviews as $review)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong>{{ $review->user->name }}</strong>
                                <div class="rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <=$review->rating)
                                        <i class="fas fa-star text-warning"></i>
                                        @else
                                        <i class="far fa-star text-warning"></i>
                                        @endif
                                        @endfor
                                </div>
                            </div>
                            <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
                        </div>
                        <p class="mb-0">{{ $review->comment }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="alert alert-info mt-3">
                Пока нет отзывов. Будьте первым, кто оставит отзыв!
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .rating {
        color: #ffc107;
    }

    .rating-input .btn-check:checked+.btn-outline-warning {
        background-color: #ffc107;
        color: white;
    }

    .progress {
        border-radius: 10px;
        background-color: #e9ecef;
    }

    .progress-bar {
        border-radius: 10px;
    }
</style>
@endpush