@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Блог</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $post->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="{{ $post->title }}">
                @endif
                <div class="card-body">
                    <h1 class="card-title">{{ $post->title }}</h1>
                    <small class="text-muted">{{ $post->created_at->format('d.m.Y H:i') }}</small>
                    <hr>
                    <div class="post-content">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Последние статьи</h5>
                </div>
                <div class="card-body">
                    @foreach($recentPosts as $recentPost)
                    <div class="mb-3 pb-2 border-bottom">
                        <a href="{{ route('blog.show', $recentPost->slug) }}" class="text-decoration-none">
                            <h6>{{ $recentPost->title }}</h6>
                            <small class="text-muted">{{ $recentPost->created_at->format('d.m.Y') }}</small>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .post-content {
        font-size: 1.1rem;
        line-height: 1.6;
    }

    .post-content p {
        margin-bottom: 1rem;
    }
</style>
@endpush