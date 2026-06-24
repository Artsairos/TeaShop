@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">Регистрация</h2>

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" id="registerForm" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Имя</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="name" name="name"
                                value="{{ old('name') }}" required
                                placeholder="Иван Петров"
                                minlength="2" maxlength="100"
                                pattern="[А-Яа-яA-Za-z\s\-]+">
                            <div class="invalid-feedback" id="nameError"></div>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                id="email" name="email"
                                value="{{ old('email') }}" required
                                placeholder="ivan@example.com"
                                autocomplete="email">
                            <div class="invalid-feedback" id="emailError"></div>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Телефон</label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                id="phone" name="phone"
                                value="{{ old('phone') }}"
                                placeholder="+7 (999) 123-45-67">
                            <div class="invalid-feedback" id="phoneError"></div>
                            @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" name="password" required
                                placeholder="Минимум 6 символов"
                                minlength="6">
                            <div class="invalid-feedback" id="passwordError"></div>
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                            <input type="password" class="form-control"
                                id="password_confirmation" name="password_confirmation" required
                                placeholder="Повторите пароль">
                            <div class="invalid-feedback" id="confirmError"></div>
                        </div>

                        <!-- ===== ДОБАВЛЕН ЧЕКБОКС СОГЛАСИЯ НА ОБРАБОТКУ ПД ===== -->
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input @error('agree') is-invalid @enderror" 
                                   id="agree" name="agree" value="1" required>
                            <label class="form-check-label" for="agree">
                                Я соглашаюсь на <a href="{{ route('privacy') }}" target="_blank">обработку персональных данных</a>
                            </label>
                            @error('agree')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="invalid-feedback" id="agreeError"></div>
                        </div>
                        <!-- =================================================== -->

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">Зарегистрироваться</button>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="text-decoration-none">Уже есть аккаунт? Войти</a>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
    $(document).ready(function() {
        $('#phone').mask('+7 (000) 000-00-00', {
            placeholder: '+7 (___) ___-__-__'
        });

        $('#registerForm').on('submit', function(e) {
            let isValid = true;

            const name = $('#name').val().trim();
            const namePattern = /^[А-Яа-яA-Za-z\s\-]+$/;

            if (name.length === 0) {
                $('#name').addClass('is-invalid');
                $('#nameError').text('Введите ваше имя');
                isValid = false;
            } else if (name.length < 2) {
                $('#name').addClass('is-invalid');
                $('#nameError').text('Имя должно содержать минимум 2 символа');
                isValid = false;
            } else if (name.length > 100) {
                $('#name').addClass('is-invalid');
                $('#nameError').text('Имя не должно превышать 100 символов');
                isValid = false;
            } else if (!namePattern.test(name)) {
                $('#name').addClass('is-invalid');
                $('#nameError').text('Имя может содержать только буквы, пробелы и дефисы');
                isValid = false;
            } else {
                $('#name').removeClass('is-invalid');
                $('#nameError').text('');
            }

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
            } else {
                $('#email').removeClass('is-invalid');
                $('#emailError').text('');
            }

            const phone = $('#phone').val();
            const phonePattern = /^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/;

            if (phone.length > 0 && !phonePattern.test(phone)) {
                $('#phone').addClass('is-invalid');
                $('#phoneError').text('Введите номер телефона в формате +7 (999) 123-45-67');
                isValid = false;
            } else {
                $('#phone').removeClass('is-invalid');
                $('#phoneError').text('');
            }

            const password = $('#password').val();

            if (password.length === 0) {
                $('#password').addClass('is-invalid');
                $('#passwordError').text('Введите пароль');
                isValid = false;
            } else if (password.length < 6) {
                $('#password').addClass('is-invalid');
                $('#passwordError').text('Пароль должен содержать минимум 6 символов');
                isValid = false;
            } else {
                $('#password').removeClass('is-invalid');
                $('#passwordError').text('');
            }

            const confirm = $('#password_confirmation').val();

            if (confirm.length === 0) {
                $('#password_confirmation').addClass('is-invalid');
                $('#confirmError').text('Подтвердите пароль');
                isValid = false;
            } else if (password !== confirm) {
                $('#password_confirmation').addClass('is-invalid');
                $('#confirmError').text('Пароли не совпадают');
                isValid = false;
            } else {
                $('#password_confirmation').removeClass('is-invalid');
                $('#confirmError').text('');
            }

            // ===== ПРОВЕРКА СОГЛАСИЯ НА ОБРАБОТКУ ПД =====
            if (!$('#agree').is(':checked')) {
                $('#agree').addClass('is-invalid');
                $('#agreeError').text('Необходимо согласиться на обработку персональных данных');
                isValid = false;
            } else {
                $('#agree').removeClass('is-invalid');
                $('#agreeError').text('');
            }
            // ============================================

            if (!isValid) {
                e.preventDefault();
            }
        });

        $('#name').on('input', function() {
            $(this).removeClass('is-invalid');
            $('#nameError').text('');
        });

        $('#email').on('input', function() {
            $(this).removeClass('is-invalid');
            $('#emailError').text('');
        });

        $('#phone').on('input', function() {
            $(this).removeClass('is-invalid');
            $('#phoneError').text('');
        });

        $('#password').on('input', function() {
            $(this).removeClass('is-invalid');
            $('#passwordError').text('');
            if ($('#password_confirmation').val().length > 0) {
                if ($(this).val() === $('#password_confirmation').val()) {
                    $('#password_confirmation').removeClass('is-invalid');
                    $('#confirmError').text('');
                } else {
                    $('#password_confirmation').addClass('is-invalid');
                    $('#confirmError').text('Пароли не совпадают');
                }
            }
        });

        $('#password_confirmation').on('input', function() {
            const password = $('#password').val();
            const confirm = $(this).val();

            if (confirm.length === 0) {
                $(this).addClass('is-invalid');
                $('#confirmError').text('Подтвердите пароль');
            } else if (password !== confirm) {
                $(this).addClass('is-invalid');
                $('#confirmError').text('Пароли не совпадают');
            } else {
                $(this).removeClass('is-invalid');
                $('#confirmError').text('');
            }
        });

        // ===== ОЧИСТКА ОШИБКИ ДЛЯ ЧЕКБОКСА =====
        $('#agree').on('change', function() {
            $(this).removeClass('is-invalid');
            $('#agreeError').text('');
        });
        // ======================================
    });
</script>
@endpush