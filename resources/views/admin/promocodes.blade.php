@extends('layouts.app')

@section('title', 'Управление промокодами')

@section('content')
<div class="container">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        <i class="fas fa-exclamation-circle"></i>
        @foreach($errors->all() as $error)
        <p class="mb-0">{{ $error }}</p>
        @endforeach
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
        <h1>Управление промокодами</h1>
        <div>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPromocodeModal">
                <i class="fas fa-plus"></i> Добавить промокод
            </button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Назад</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header" style="background-color: #6f42c1; color: white;">
            <h5 class="mb-0"><i class="fas fa-tag"></i> Список промокодов</h5>
        </div>
        <div class="card-body">
            @if($promocodes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Код</th>
                            <th>Скидка</th>
                            <th>Действителен до</th>
                            <th>Использовано</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($promocodes as $promocode)
                        <tr>
                            <td>{{ $promocode->id }}</td>
                            <td><strong>{{ $promocode->code }}</strong></span></td>
                            <td><span class="badge bg-success">{{ $promocode->discount }}%</span></span></td>
                            <td>{{ $promocode->expires_at ? $promocode->expires_at->format('d.m.Y') : '∞ (безлимитный)' }}</span></td>
                            <td>{{ $promocode->used_count }} раз</span></td>
                            <td>
                                @if($promocode->is_active && (!$promocode->expires_at || !$promocode->expires_at->isPast()))
                                <span class="badge bg-success">Активен</span>
                                @else
                                <span class="badge bg-danger">Неактивен</span>
                                @endif
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPromocodeModal{{ $promocode->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deletePromocodeModal{{ $promocode->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $promocodes->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-tag fa-4x text-muted mb-3"></i>
                <h5>Нет промокодов</h5>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPromocodeModal">Добавить первый промокод</button>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="addPromocodeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.promocodes.store') }}">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Добавить промокод</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Код промокода</label>
                        <input type="text" name="code" class="form-control" placeholder="SALE10" required>
                        <small class="text-muted">Будет преобразован в верхний регистр</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Скидка (%)</label>
                        <input type="number" name="discount" class="form-control" min="1" max="10" required>
                        <small class="text-muted">От 1% до 10%</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Действителен до</label>
                        <input type="date" name="expires_at" class="form-control">
                        <small class="text-muted">Оставьте пустым для безлимитного (бессрочного) промокода</small>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" value="1" checked>
                        <label class="form-check-label">Активен</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-success">Добавить</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($promocodes as $promocode)
<div class="modal fade" id="editPromocodeModal{{ $promocode->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.promocodes.update', $promocode) }}">
                @csrf
                @method('PUT')
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Редактировать промокод</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Код промокода</label>
                        <input type="text" name="code" class="form-control" value="{{ $promocode->code }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Скидка (%)</label>
                        <input type="number" name="discount" class="form-control" min="1" max="10" value="{{ $promocode->discount }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Действителен до</label>
                        <input type="date" name="expires_at" class="form-control" value="{{ $promocode->expires_at?->format('Y-m-d') }}">
                        <small class="text-muted">Оставьте пустым для безлимитного промокода</small>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ $promocode->is_active ? 'checked' : '' }}>
                        <label class="form-check-label">Активен</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deletePromocodeModal{{ $promocode->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Вы уверены, что хотите удалить промокод <strong>{{ $promocode->code }}</strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <form action="{{ route('admin.promocodes.delete', $promocode) }}" method="POST">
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