@extends('layouts.app')

@section('title', 'Управление пользователями')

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
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
        <h1>Управление пользователями</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Назад в админ-панель</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Список пользователей</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Телефон</th>
                            <th>Бонусы</th>
                            <th>Роль</th>
                            <th>Дата регистрации</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</a></td>
                            <td>{{ $user->name }}</a></td>
                            <td>{{ $user->email }}</a></td>
                            <td>{{ $user->phone ?? '—' }}</a></td>
                            <td>{{ number_format($user->bonus_balance, 0) }} ₽</span></td>
                            <td>
                                @if($user->is_admin)
                                <span class="badge bg-danger">Администратор</span>
                                @else
                                <span class="badge bg-secondary">Пользователь</span>
                                @endif
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d.m.Y') }}</span></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                @if($user->id != auth()->id())
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>

@foreach($users as $user)
<div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Редактирование пользователя: {{ $user->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name_{{ $user->id }}" class="form-label">Имя</label>
                        <input type="text" class="form-control" id="name_{{ $user->id }}" name="name" value="{{ $user->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email_{{ $user->id }}" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email_{{ $user->id }}" name="email" value="{{ $user->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone_{{ $user->id }}" class="form-label">Телефон</label>
                        <input type="text" class="form-control" id="phone_{{ $user->id }}" name="phone" value="{{ $user->phone }}">
                    </div>
                    <div class="mb-3">
                        <label for="bonus_balance_{{ $user->id }}" class="form-label">Бонусный счёт (₽)</label>
                        <input type="number" class="form-control" id="bonus_balance_{{ $user->id }}" name="bonus_balance" value="{{ $user->bonus_balance }}" min="0" step="10">
                        <small class="text-muted">Можно начислить или списать бонусы вручную</small>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_admin_{{ $user->id }}" name="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_admin_{{ $user->id }}">Администратор</label>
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

<div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Вы уверены, что хотите удалить пользователя <strong>{{ $user->name }}</strong>?</p>
                <p class="text-muted small mb-0">Это действие нельзя отменить.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <form action="{{ route('admin.users.delete', $user) }}" method="POST" class="d-inline">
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