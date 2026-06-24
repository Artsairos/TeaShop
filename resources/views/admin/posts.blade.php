@extends('layouts.app')

@section('title', 'Управление блогом')

@section('content')
<div class="container">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
        <h1>Управление статьями</h1>
        <div>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Добавить статью
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Назад</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Список статей</h5>
        </div>
        <div class="card-body">
            @if($posts->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Картинка</th>
                            <th>Название</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                        <tr>
                            <td>{{ $post->id }}</span></td>
                            <td>
                                @if($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" style="height: 40px; width: 40px; object-fit: cover; border-radius: 5px;">
                                @else
                                <i class="fas fa-newspaper fa-2x text-muted"></i>
                                @endif
                                </span>
                            </td>
                            <td>{{ $post->title }}</span></td>
                            <td>
                                @if($post->is_published)
                                <span class="badge bg-success">Опубликовано</span>
                                @else
                                <span class="badge bg-secondary">Черновик</span>
                                @endif
                                </span>
                            </td>
                            <td>{{ $post->created_at->format('d.m.Y') }}</span></td>
                            <td>
                                <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deletePostModal{{ $post->id }}">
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
                {{ $posts->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                <h5>Нет статей</h5>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-success">Добавить первую статью</a>
            </div>
            @endif
        </div>
    </div>
</div>

@foreach($posts as $post)
<div class="modal fade" id="deletePostModal{{ $post->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Вы уверены, что хотите удалить статью <strong>{{ $post->title }}</strong>?</p>
                <p class="text-muted small mb-0">Статья будет удалена безвозвратно.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <form action="{{ route('admin.posts.delete', $post) }}" method="POST" class="d-inline">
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