<footer class="bg-dark text-white pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="text-success mb-3"><i class="fas fa-mug-hot"></i> Чайный Мир</h5>
                <p class="text-white-50">Лучший чай со всего света. Только натуральные листья, собранные вручную.</p>
                <div class="mt-3">
                    <a href="https://vk.com/" class="text-white-50 me-4 text-decoration-none d-inline-block">
                        <i class="fab fa-vk fa-lg me-1"></i> ВКонтакте
                    </a>
                    <a href="https://ok.ru/" class="text-white-50 text-decoration-none d-inline-block">
                        <i class="fab fa-odnoklassniki fa-lg me-1"></i> Одноклассники
                    </a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="mb-3">Информация</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('about') }}" class="text-white-50 text-decoration-none hover-text-success">О нас</a></li>
                    <li class="mb-2"><a href="{{ route('privacy') }}" class="text-white-50 text-decoration-none hover-text-success">Политика конфиденциальности</a></li>
                    <li class="mb-2"><a href="{{ route('terms') }}" class="text-white-50 text-decoration-none hover-text-success">Условия использования</a></li>
                    <li class="mb-2"><a href="{{ route('blog.index') }}" class="text-white-50 text-decoration-none hover-text-success">Блог</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="mb-3">Контакты</h5>
                <address class="text-white-50">
                    <p class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> г. Челябинск, ул. Гагарина, 7</p>
                    <p class="mb-2"><i class="fas fa-phone me-2"></i> +7 (900) 000-00-00</p>
                    <p class="mb-2"><i class="fas fa-envelope me-2"></i> info@tea-shop.ru</p>
                    <p class="mb-0"><i class="fas fa-clock me-2"></i> Ежедневно: 10:00 - 21:00</p>
                </address>
            </div>
        </div>
        <hr class="bg-white-50">
        <div class="text-center text-white-50">
            <small>&copy; {{ date('Y') }} Чайный Мир. Все права защищены.</small>
        </div>
    </div>
</footer>
<style>
    .hover-text-success:hover {
        color: #2e7d32 !important;
        transition: color 0.3s ease;
    }
</style>