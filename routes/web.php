<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Каталог и карточка товара
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/product/{slug}', [CatalogController::class, 'show'])->name('product.show');

// Корзина
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/apply-promocode', [CartController::class, 'applyPromocode'])->name('cart.apply_promocode');
Route::post('/cart/remove-promocode', [CartController::class, 'removePromocode'])->name('cart.remove_promocode');

// Оформление заказа
Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout')->middleware('auth');

// Отзывы
Route::post('/review/{product}', [CatalogController::class, 'storeReview'])->name('review.store')->middleware('auth');

// Авторизация
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Профиль пользователя (только для авторизованных)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/my-orders', [ProfileController::class, 'myOrders'])->name('my-orders');
    Route::put('/order/cancel/{order}', [ProfileController::class, 'cancelOrder'])->name('order.cancel');
    Route::get('/favorites', [ProfileController::class, 'favorites'])->name('favorites');
    Route::post('/favorites/add/{product}', [ProfileController::class, 'addToFavorites'])->name('favorites.add');
    Route::delete('/favorites/remove/{product}', [ProfileController::class, 'removeFromFavorites'])->name('favorites.remove');
});
// Применение бонусов
Route::post('/cart/apply-bonuses', [CartController::class, 'applyBonuses'])->name('cart.apply_bonuses')->middleware('auth');
// Админ панель
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');

    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::put('/orders/{order}', [AdminController::class, 'updateOrder'])->name('orders.update');
    Route::delete('/orders/{order}', [AdminController::class, 'deleteOrder'])->name('orders.delete');

    // Товары
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.delete');

    // Категории
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('categories.edit');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');

    // Блог
    Route::get('/posts', [AdminController::class, 'posts'])->name('posts');
    Route::get('/posts/create', [AdminController::class, 'createPost'])->name('posts.create');
    Route::post('/posts', [AdminController::class, 'storePost'])->name('posts.store');
    Route::get('/posts/{post}/edit', [AdminController::class, 'editPost'])->name('posts.edit');
    Route::put('/posts/{post}', [AdminController::class, 'updatePost'])->name('posts.update');
    Route::delete('/posts/{post}', [AdminController::class, 'deletePost'])->name('posts.delete');

    // Обратная связь
    Route::get('/feedback', [AdminController::class, 'feedback'])->name('feedback');
    Route::delete('/feedback/{feedback}', [AdminController::class, 'deleteFeedback'])->name('feedback.delete');
    Route::patch('/feedback/{feedback}/read', [AdminController::class, 'markFeedbackAsRead'])->name('feedback.read');

    // Слайдер
    Route::get('/sliders', [AdminController::class, 'sliders'])->name('sliders');
    Route::post('/sliders', [AdminController::class, 'storeSlider'])->name('sliders.store');
    Route::put('/sliders/{slider}', [AdminController::class, 'updateSlider'])->name('sliders.update');
    Route::delete('/sliders/{slider}', [AdminController::class, 'deleteSlider'])->name('sliders.delete');
    Route::post('/sliders/{slider}/up', [AdminController::class, 'moveSliderUp'])->name('sliders.up');
    Route::post('/sliders/{slider}/down', [AdminController::class, 'moveSliderDown'])->name('sliders.down');

    // Отзывы
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::delete('/reviews/{review}', [AdminController::class, 'deleteReview'])->name('reviews.delete');
    Route::patch('/reviews/{review}/toggle-status', [AdminController::class, 'toggleReviewStatus'])->name('reviews.toggle');

    // Промокоды
    Route::get('/promocodes', [AdminController::class, 'promocodes'])->name('promocodes');
    Route::post('/promocodes', [AdminController::class, 'storePromocode'])->name('promocodes.store');
    Route::put('/promocodes/{promocode}', [AdminController::class, 'updatePromocode'])->name('promocodes.update');
    Route::delete('/promocodes/{promocode}', [AdminController::class, 'deletePromocode'])->name('promocodes.delete');
});

// Страницы
Route::get('/about', function () {
    return view('about');
})->name('about');
Route::get('/contacts', function () {
    return view('contacts');
})->name('contacts');
Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');
Route::get('/terms', function () {
    return view('terms');
})->name('terms');

// Обратная связь
Route::post('/feedback', [HomeController::class, 'sendFeedback'])->name('feedback.send');

// Блог
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
