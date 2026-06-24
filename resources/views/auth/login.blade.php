@extends('layouts.app')

@section('title', 'Вход в личный кабинет')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">Вход</h2>

                    <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                id="email" name="email"
                                value="{{ old('email') }}" required
                                placeholder="ivan@example.com"
                                autocomplete="email">
                            <div class="invalid-feedback" id="emailError">
                                @error('email'){{ $message }}@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" name="password" required
                                placeholder="••••••••">
                            <div class="invalid-feedback" id="passwordError">
                                @error('password'){{ $message }}@enderror
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">Войти</button>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('register') }}" class="text-decoration-none">Нет аккаунта? Зарегистрироваться</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#loginForm').on('submit', function(e) {
            let isValid = true;

            $('#email').removeClass('is-invalid');
            $('#password').removeClass('is-invalid');
            $('#emailError').text('');
            $('#passwordError').text('');

            const email = $('#email').val();
            const emailPattern = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;

            if (email.length === 0) {
                $('#email').addClass('is-invalid');
                $('#emailError').text('Введите ваш email');
                isValid = false;
            } else if (!emailPattern.test(email)) {
                $('#email').addClass('is-invalid');
                $('#emailError').text('Введите корректный email (например: name@domain.com)');
                isValid = false;
            }

            const password = $('#password').val();

            if (password.length === 0) {
                $('#password').addClass('is-invalid');
                $('#passwordError').text('Введите пароль');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        $('#email').on('input', function() {
            $(this).removeClass('is-invalid');
            $('#emailError').text('');
        });

        $('#password').on('input', function() {
            $(this).removeClass('is-invalid');
            $('#passwordError').text('');
        });
    });
</script>
@endpush