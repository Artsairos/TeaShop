@extends('layouts.app')

@section('title', 'Политика конфиденциальности')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item active" aria-current="page">Политика конфиденциальности</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4 fw-bold text-success">Политика конфиденциальности</h1>
            <div class="underline mx-auto"></div>
            <p class="lead text-muted mt-3">Последнее обновление: 8 июня 2025 года</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-5">
                    <p>Интернет-магазин "Чайный Мир" (ИП Иванов Иван Иванович, ИНН 1234567890, далее — «Компания») уважает ваше право на конфиденциальность и обязуется защищать ваши персональные данные. Настоящая Политика конфиденциальности описывает, какие данные мы собираем, как мы их используем и защищаем.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0">1. Какие данные мы собираем</h5>
                </div>
                <div class="card-body">
                    <p>При регистрации на сайте и оформлении заказа мы можем собирать следующую информацию:</p>
                    <ul>
                        <li><strong>Контактные данные:</strong> имя, фамилия, адрес электронной почты, номер телефона, адрес доставки.</li>
                        <li><strong>Данные о заказах:</strong> список приобретенных товаров, сумма заказа, способ доставки и оплаты, применённые промокоды и бонусы.</li>
                        <li><strong>Технические данные:</strong> IP-адрес, тип браузера, операционная система, время посещения сайта.</li>
                        <li><strong>Данные об аккаунте:</strong> история заказов, избранные товары, отзывы, бонусный баланс.</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0">2. Как мы используем ваши данные</h5>
                </div>
                <div class="card-body">
                    <p>Собранные данные используются для следующих целей:</p>
                    <ul>
                        <li>Обработка и доставка ваших заказов;</li>
                        <li>Начисление и списание бонусов в рамках бонусной программы;</li>
                        <li>Применение промокодов и скидок;</li>
                        <li>Связь с вами по вопросам заказов и возвратов;</li>
                        <li>Улучшение качества обслуживания и работы сайта;</li>
                        <li>Информирование о новых поступлениях, акциях и скидках (только с вашего согласия);</li>
                        <li>Предотвращение мошенничества и обеспечение безопасности.</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0">3. Передача данных третьим лицам</h5>
                </div>
                <div class="card-body">
                    <p>Мы не передаем ваши персональные данные третьим лицам, за исключением случаев, предусмотренных законодательством РФ, а также случаев, необходимых для выполнения заказа:</p>
                    <ul>
                        <li>Службам доставки (для передачи заказа);</li>
                        <li>Платежным системам (для обработки платежей);</li>
                        <li>Почтовым сервисам (для отправки уведомлений).</li>
                    </ul>
                    <p>Все партнеры обязаны соблюдать конфиденциальность и не использовать ваши данные в иных целях.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0">4. Хранение и защита данных</h5>
                </div>
                <div class="card-body">
                    <p>Мы принимаем все необходимые меры для защиты ваших данных от несанкционированного доступа, изменения, раскрытия или уничтожения:</p>
                    <ul>
                        <li>Данные хранятся на защищенных серверах;</li>
                        <li>Используется SSL-шифрование при передаче данных;</li>
                        <li>Доступ к данным имеют только авторизованные сотрудники;</li>
                        <li>Пароли хранятся в зашифрованном виде.</li>
                    </ul>
                    <p>Ваши данные хранятся в течение всего времени использования сайта и в течение 5 лет после последнего взаимодействия, если иное не требуется по закону.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0">5. Ваши права</h5>
                </div>
                <div class="card-body">
                    <p>Вы имеете право:</p>
                    <ul>
                        <li>Получить информацию о том, какие данные о вас хранятся;</li>
                        <li>Изменить или обновить свои данные в личном кабинете;</li>
                        <li>Запросить удаление ваших данных (кроме случаев, когда хранение обязательно по закону);</li>
                        <li>Отказаться от получения рассылок в любой момент;</li>
                        <li>Запросить выписку по бонусному счёту.</li>
                    </ul>
                    <p>Для реализации этих прав свяжитесь с нами по email: <a href="mailto:info@tea-shop.ru" class="text-success">info@tea-shop.ru</a></p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0">6. Бонусная программа</h5>
                </div>
                <div class="card-body">
                    <p>В рамках бонусной программы «Чайный Мир»:</p>
                    <ul>
                        <li>За каждый оплаченный заказ начисляется 5% от суммы заказа в виде бонусов (максимум 500 бонусов за заказ);</li>
                        <li>Бонусы начисляются только при оплате заказа (не при его оформлении);</li>
                        <li>Бонусы можно использовать для оплаты до 10% от стоимости нового заказа;</li>
                        <li>При использовании бонусов в заказе, бонусы за этот заказ не начисляются;</li>
                        <li>Бонусы сгорают через 365 дней после начисления.</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0">7. Cookies и файлы журналов</h5>
                </div>
                <div class="card-body">
                    <p>Наш сайт использует файлы cookies для улучшения работы сайта и анализа трафика. Вы можете отключить cookies в настройках браузера, но это может повлиять на функциональность сайта (например, на работу корзины и авторизацию).</p>
                    <p>Собираемые технические данные (IP-адрес, тип браузера и т.д.) используются только для статистического анализа и не идентифицируют вас лично.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0">8. Изменение Политики конфиденциальности</h5>
                </div>
                <div class="card-body">
                    <p>Мы оставляем за собой право вносить изменения в настоящую Политику конфиденциальности. Новая версия вступает в силу с момента ее публикации на сайте. Рекомендуем периодически проверять эту страницу.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white border-0 rounded-top-4">
                    <h5 class="mb-0">9. Контактная информация</h5>
                </div>
                <div class="card-body">
                    <p>По всем вопросам, связанным с обработкой персональных данных, вы можете связаться с нами:</p>
                    <p><strong>Email:</strong> <a href="mailto:info@tea-shop.ru" class="text-success">info@tea-shop.ru</a><br>
                        <strong>Телефон:</strong> +7 (900) 000-00-00<br>
                        <strong>Адрес:</strong> г. Челябинск, ул. Гагарина, 7
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .underline {
        width: 80px;
        height: 3px;
        background-color: #2e7d32;
        margin-top: -5px;
    }

    .rounded-top-4 {
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
    }

    ul {
        padding-left: 1.5rem;
    }

    ul li {
        margin-bottom: 0.5rem;
    }
</style>
@endpush