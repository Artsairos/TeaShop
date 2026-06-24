@extends('layouts.app')

@section('title', 'Редактирование товара')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
        <h1>Редактирование товара: {{ $product->name }}</h1>
        <a href="{{ route('admin.products') }}" class="btn btn-secondary">← Назад к списку</a>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
        <p class="mb-0">{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Название <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Цена (₽) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $product->price) }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Количество <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity) }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Вес/объем</label>
                        <input type="text" name="weight" class="form-control" value="{{ old('weight', $product->weight) }}" placeholder="100г, 200мл">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Категория <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Текущая картинка</label>
                    @if($product->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="height: 100px;">
                    </div>
                    @else
                    <p class="text-muted">Нет картинки</p>
                    @endif
                    <label class="form-label">Новая картинка</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label">Описание</label>
                    <textarea name="description" class="form-control" rows="6">{{ old('description', $product->description) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                <a href="{{ route('admin.products') }}" class="btn btn-secondary">Отмена</a>
            </form>
        </div>
    </div>
</div>
@endsection