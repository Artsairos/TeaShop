@extends('layouts.app')

@section('title', 'Управление отзывами')

@section('content')
<div class="container">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
        <h1>Управление отзывами</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Назад в админ-панель</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['total'] }}</h3>
                    <p class="mb-0">Всего отзывов</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h3>{{ $stats['pending'] }}</h3>
                    <p class="mb-0">На модерации</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['approved'] }}</h3>
                    <p class="mb-0">Одобрено</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3>{{ number_format($stats['average'], 1) }}</h3>
                    <p class="mb-0">Средний рейтинг</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Список отзывов</h5>
        </div>
        <div class="card-body">
            @if($reviews->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Товар</th>
                            <th>Пользователь</th>
                            <th>Оценка</th>
                            <th>Отзыв</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reviews as $review)
                        <tr>
                            <td>{{ $review->id }}</td>
                            <td>
                                <a href="{{ route('product.show', $review->product->slug) }}" target="_blank">
                                    {{ Str::limit($review->product->name, 30) }}
                                </a>
                            </td>
                            <td>{{ $review->user->name }}</td>
                            <td>
                                <div class="rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <=$review->rating)
                                        <i class="fas fa-star text-warning"></i>
                                        @else
                                        <i class="far fa-star text-warning"></i>
                                        @endif
                                        @endfor
                                </div>
                            </td>
                            <td>{{ Str::limit($review->comment, 60) }}</td>
                            <td>{{ $review->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                @if($review->is_approved)
                                <span class="badge bg-success">Одобрен</span>
                                @else
                                <span class="badge bg-warning">На модерации</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.reviews.toggle', $review) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    @if($review->is_approved)
                                    <button type="submit" class="btn btn-sm btn-warning" title="Скрыть отзыв">
                                        <i class="fas fa-eye-slash"></i>
                                    </button>
                                    @else
                                    <button type="submit" class="btn btn-sm btn-success" title="Одобрить отзыв">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                    @endif
                                </form>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteReviewModal{{ $review->id }}" title="Удалить">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @else
            <div class="text-center py-5">
                <i class="fas fa-comment-dots fa-4x text-muted mb-3"></i>
                <h5>Нет отзывов</h5>
                <p class="text-muted">Пока никто не оставил отзыв</p>
            </div>
            @endif
        </div>
    </div>
</div>

@foreach($reviews as $review)
<div class="modal fade" id="deleteReviewModal{{ $review->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Вы уверены, что хотите удалить отзыв пользователя <strong>{{ $review->user->name }}</strong>?</p>
                <p class="text-muted small mb-0">Отзыв будет удалён безвозвратно.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <form action="{{ route('admin.reviews.delete', $review) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Да, удалить</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@push('styles')
<style>
    .rating {
        white-space: nowrap;
    }
</style>
@endpush
@endsection