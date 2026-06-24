@extends('layouts.app')

@section('title', 'Управление слайдером')

@section('content')
<div class="container">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
        <h1>Управление слайдером</h1>
        <div>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addSlideModal">
                <i class="fas fa-plus"></i> Добавить слайд
            </button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Назад</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Слайды</h5>
        </div>
        <div class="card-body">
            @if($sliders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Порядок</th>
                            <th>Изображение</th>
                            <th>Заголовок</th>
                            <th>Подзаголовок</th>
                            <th>Кнопка</th>
                            <th>Статус</th>
                            <th>Сортировка</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sliders as $slide)
                        <tr>
                            <td>{{ $slide->sort_order }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $slide->image) }}" style="height: 50px; width: 80px; object-fit: cover; border-radius: 5px;">
                                </span>
                            </td>
                            <td>{{ $slide->title ?? '—' }}</span></td>
                            <td>{{ Str::limit($slide->subtitle, 50) ?? '—' }}</span></td>
                            <td>{{ $slide->button_text ?? '—' }}</span></td>
                            <td>
                                @if($slide->is_active)
                                <span class="badge bg-success">Активен</span>
                                @else
                                <span class="badge bg-secondary">Скрыт</span>
                                @endif
                                </span>
                            </td>
                            <td>
                                @if(!$loop->first)
                                <form action="{{ route('admin.sliders.up', $slide) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Вверх">
                                        <i class="fas fa-arrow-up"></i>
                                    </button>
                                </form>
                                @endif
                                @if(!$loop->last)
                                <form action="{{ route('admin.sliders.down', $slide) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Вниз">
                                        <i class="fas fa-arrow-down"></i>
                                    </button>
                                </form>
                                @endif
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editSlideModal{{ $slide->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteSlideModal{{ $slide->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-images fa-4x text-muted mb-3"></i>
                <h5>Нет слайдов</h5>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addSlideModal">Добавить первый слайд</button>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="addSlideModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.sliders.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Добавить слайд</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Заголовок</label>
                            <input type="text" name="title" class="form-control" placeholder="Добро пожаловать в Чайный Мир!">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Порядок сортировки</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ $sliders->count() + 1 }}">
                            <small class="text-muted">Чем меньше число, тем выше слайд</small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Подзаголовок</label>
                        <textarea name="subtitle" class="form-control" rows="2" placeholder="Лучший чай со всего света. Только натуральные листья, собранные вручную."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Текст кнопки</label>
                            <input type="text" name="button_text" class="form-control" placeholder="Перейти в каталог">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ссылка кнопки</label>
                            <input type="text" name="button_link" class="form-control" placeholder="/catalog">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Фоновое изображение</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                        <small class="text-muted">Рекомендуемый размер: 1920x600 пикселей</small>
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

@foreach($sliders as $slide)
<div class="modal fade" id="editSlideModal{{ $slide->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.sliders.update', $slide) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Редактировать слайд</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Заголовок</label>
                            <input type="text" name="title" class="form-control" value="{{ $slide->title }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Порядок сортировки</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ $slide->sort_order }}">
                            <small class="text-muted">Чем меньше число, тем выше слайд</small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Подзаголовок</label>
                        <textarea name="subtitle" class="form-control" rows="2">{{ $slide->subtitle }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Текст кнопки</label>
                            <input type="text" name="button_text" class="form-control" value="{{ $slide->button_text }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ссылка кнопки</label>
                            <input type="text" name="button_link" class="form-control" value="{{ $slide->button_link }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Текущее изображение</label>
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $slide->image) }}" style="height: 100px;">
                        </div>
                        <label class="form-label">Новое изображение</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ $slide->is_active ? 'checked' : '' }}>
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

<div class="modal fade" id="deleteSlideModal{{ $slide->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Вы уверены, что хотите удалить слайд <strong>{{ $slide->title ?? 'без названия' }}</strong>?</p>
                <p class="text-muted small mb-0">Слайд будет удалён безвозвратно.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <form action="{{ route('admin.sliders.delete', $slide) }}" method="POST" class="d-inline">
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