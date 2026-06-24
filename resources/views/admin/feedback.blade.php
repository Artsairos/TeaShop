@extends('layouts.app')

@section('title', 'Обратная связь')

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
        <h1>Обратная связь</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Назад в админ-панель</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Сообщения от пользователей</h5>
        </div>
        <div class="card-body">
            @if($feedbacks->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Сообщение</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feedbacks as $feedback)
                        <tr id="feedback-row-{{ $feedback->id }}">
                            <td>{{ $feedback->id }}</td>
                            <td>{{ $feedback->name }}</td>
                            <td>{{ $feedback->email }}</td>
                            <td>{{ Str::limit($feedback->message, 80) }}</td>
                            <td>{{ $feedback->created_at->format('d.m.Y H:i') }}</td>
                            <td id="status-{{ $feedback->id }}">
                                @if($feedback->is_read)
                                <span class="badge bg-success">Прочитано</span>
                                @else
                                <span class="badge bg-warning">Новое</span>
                                @endif
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary view-feedback"
                                    data-id="{{ $feedback->id }}"
                                    data-name="{{ $feedback->name }}"
                                    data-email="{{ $feedback->email }}"
                                    data-message="{{ $feedback->message }}"
                                    data-date="{{ $feedback->created_at->format('d.m.Y H:i:s') }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteFeedbackModal{{ $feedback->id }}">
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
                {{ $feedbacks->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-envelope-open-text fa-4x text-muted mb-3"></i>
                <h5>Нет сообщений</h5>
                <p class="text-muted">Пока никто не отправил обратную связь</p>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="feedbackModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Сообщение</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>От:</strong> <span id="modal-name"></span> (<span id="modal-email"></span>)</p>
                <p><strong>Дата:</strong> <span id="modal-date"></span></p>
                <hr>
                <p><strong>Сообщение:</strong></p>
                <p id="modal-message" class="bg-light p-3 rounded"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

@foreach($feedbacks as $feedback)
<div class="modal fade" id="deleteFeedbackModal{{ $feedback->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Вы уверены, что хотите удалить сообщение от <strong>{{ $feedback->name }}</strong>?</p>
                <p class="text-muted small mb-0">Сообщение будет удалено безвозвратно.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <form action="{{ route('admin.feedback.delete', $feedback) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Да, удалить</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        document.querySelectorAll('.view-feedback').forEach(button => {
            button.addEventListener('click', async function() {
                const feedbackId = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const email = this.getAttribute('data-email');
                const message = this.getAttribute('data-message');
                const date = this.getAttribute('data-date');

                document.getElementById('modal-name').innerText = name;
                document.getElementById('modal-email').innerText = email;
                document.getElementById('modal-date').innerText = date;
                document.getElementById('modal-message').innerHTML = message.replace(/\n/g, '<br>');

                modal.show();

                try {
                    const response = await fetch(`/admin/feedback/${feedbackId}/read`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        const statusCell = document.getElementById(`status-${feedbackId}`);
                        if (statusCell) {
                            statusCell.innerHTML = '<span class="badge bg-success">Прочитано</span>';
                        }
                    }
                } catch (error) {
                    console.error('Ошибка при обновлении статуса:', error);
                }
            });
        });
    });
</script>
@endsection