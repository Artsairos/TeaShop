<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = $user->orders()->orderBy('created_at', 'desc')->take(5)->get();

        return view('profile.index', compact('user', 'orders'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ], [
            'name.required' => 'Введите ваше имя',
            'name.max' => 'Имя не должно превышать 255 символов',
            'email.required' => 'Введите ваш email',
            'email.email' => 'Введите корректный email (например: name@domain.com)',
            'email.unique' => 'Этот email уже используется другим пользователем',
            'phone.max' => 'Номер телефона не должен превышать 20 символов',
            'address.max' => 'Адрес не должен превышать 500 символов',
        ]);

        $changes = [];

        if ($request->filled('new_password')) {
            $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:6|confirmed',
            ], [
                'current_password.required' => 'Введите текущий пароль',
                'new_password.required' => 'Введите новый пароль',
                'new_password.min' => 'Новый пароль должен содержать минимум 6 символов',
                'new_password.confirmed' => 'Подтверждение пароля не совпадает',
            ]);

            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Текущий пароль указан неверно']);
            }

            $user->password = Hash::make($request->new_password);
            $changes[] = 'пароль';
        }

        if ($user->name != $request->name) {
            $user->name = $request->name;
            $changes[] = 'имя';
        }

        if ($user->phone != $request->phone) {
            $user->phone = $request->phone;
            $changes[] = 'телефон';
        }

        if ($user->address != $request->address) {
            $user->address = $request->address;
            $changes[] = 'адрес';
        }

        if ($user->email != $request->email) {
            $user->email = $request->email;
            $changes[] = 'email';
        }

        $user->save();

        if (count($changes) > 0) {
            $message = 'Данные успешно обновлены: ' . implode(', ', $changes) . '.';
        } else {
            $message = 'Данные не были изменены.';
        }

        return redirect()->route('profile')->with('success', $message);
    }

    public function myOrders()
    {
        $orders = Auth::user()->orders()->with('items')->orderBy('created_at', 'desc')->paginate(10);
        return view('profile.orders', compact('orders'));
    }

    public function cancelOrder(Order $order)
    {
        if ($order->user_id != auth()->id()) {
            abort(403);
        }

        if ($order->status != 'pending') {
            return back()->with('error', 'Этот заказ уже нельзя отменить');
        }

        if ($order->bonus_used > 0) {
            $user = auth()->user();
            $user->addBonus($order->bonus_used);
        }

        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->quantity += $item->quantity;
                $product->save();
            }
        }

        $order->status = 'cancelled';
        $order->save();

        $message = 'Заказ #' . $order->id . ' отменен. Товары возвращены на склад.';
        if ($order->bonus_used > 0) {
            $message .= ' Возвращено бонусов: ' . number_format($order->bonus_used, 0) . ' ₽.';
        }

        return back()->with('success', $message);
    }

    public function favorites()
    {
        $favorites = Auth::user()->favorites()->with('product')->get();
        return view('profile.favorites', compact('favorites'));
    }

    public function addToFavorites($productId)
    {
        $user = Auth::user();

        if (!$user->favorites()->where('product_id', $productId)->exists()) {
            $user->favorites()->create(['product_id' => $productId]);
            return back()->with('success', 'Товар добавлен в избранное');
        }

        return back()->with('info', 'Товар уже в избранном');
    }

    public function removeFromFavorites($productId)
    {
        Auth::user()->favorites()->where('product_id', $productId)->delete();
        return back()->with('success', 'Товар удален из избранного');
    }
}
