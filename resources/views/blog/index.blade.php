@extends('layouts.app')

@section('title', 'Блог')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item active" aria-current="page">Блог</li>
        </ol>
    </nav>

    <h1 class="mb-4">Новости и статьи</h1>

    <div class="row">
        @forelse($posts as $post)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                @else
                <div class="card-img-top bg-light text-center py-5">
                    <i class="fas fa-newspaper fa-3x text-muted"></i>
                </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $post->title }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($post->short_description ?? $post->content, 100) }}</p>
                    <small class="text-muted">{{ $post->created_at->format('d.m.Y') }}</small>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-sm btn-success">Читать →</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
            <h5>Пока нет статей</h5>
            <p class="text-muted">Скоро здесь появятся новости</p>
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $posts->links() }}
    </div>
</div>
@endsection