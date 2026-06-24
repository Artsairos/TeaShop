@extends('layouts.app')

@section('title', 'Редактирование статьи')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
        <h1>Редактирование: {{ $post->title }}</h1>
        <a href="{{ route('admin.posts') }}" class="btn btn-secondary">← Назад</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Заголовок</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
                    @error('title')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug (URL-идентификатор)</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $post->slug) }}" required>
                    @error('slug')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Краткое описание</label>
                    <textarea name="short_description" class="form-control" rows="2">{{ old('short_description', $post->short_description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Полное содержание</label>
                    <textarea name="content" class="form-control" rows="10" required>{{ old('content', $post->content) }}</textarea>
                    @error('content')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Текущая картинка</label>
                    @if($post->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $post->image) }}" style="height: 100px;">
                    </div>
                    @else
                    <p class="text-muted">Нет изображения</p>
                    @endif
                    <label class="form-label">Новая картинка</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @error('image')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="is_published" class="form-check-input" id="is_published" value="1" {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_published">Опубликовано (снимите галочку, чтобы сохранить как черновик)</label>
                </div>

                <button type="submit" class="btn btn-primary">Сохранить изменения</button>
            </form>
        </div>
    </div>
</div>
@endsection