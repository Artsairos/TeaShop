@extends('layouts.app')

@section('title', 'Редактирование категории')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
        <h1>Редактирование категории: {{ $category->name }}</h1>
        <a href="{{ route('admin.categories') }}" class="btn btn-secondary">← Назад</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Название категории</label>
                    <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug (уникальный идентификатор)</label>
                    <input type="text" name="slug" class="form-control" value="{{ $category->slug }}" required>
                    <small class="text-muted">Например: rassypchatoy, zeleniy-chay</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Описание</label>
                    <textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Текущая картинка</label>
                    @if($category->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" style="height: 100px;">
                    </div>
                    @else
                    <p class="text-muted">Нет картинки</p>
                    @endif
                    <label class="form-label">Новая картинка</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small class="text-muted">Загрузите новую картинку, чтобы заменить текущую</small>
                </div>

                <button type="submit" class="btn btn-primary">Сохранить изменения</button>
            </form>
        </div>
    </div>
</div>
@endsection