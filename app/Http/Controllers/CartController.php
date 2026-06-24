<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Promocode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getCart();
        $cartCount = $cart->items()->sum('quantity');
        session(['cart_count' => $cartCount]);

        $cartItems = $cart->items()->with('product')->get();
        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        $discount = 0;
        $appliedPromocode = null;

        if (session()->has('promocode')) {
            $promocode = Promocode::where('code', session('promocode'))->first();
            if ($promocode && $promocode->isValid()) {
                $appliedPromocode = $promocode;
                $discount = $promocode->applyDiscount($subtotal);
            } else {
                session()->forget('promocode');
            }
        }

        $maxBonusUse = 0;
        if (auth()->check()) {
            $user = auth()->user();
            $maxBonusUse = $user->getMaxBonusUsage($subtotal);
        }

        $bonusDiscount = 0;
        $useBonus = session('use_bonus', false);

        if (auth()->check() && $useBonus) {
            $bonusDiscount = min($maxBonusUse, session('bonus_amount', 0));
            session(['bonus_amount' => $bonusDiscount]);
        }

        $total = $subtotal - $discount - $bonusDiscount;

        return view('cart.index', compact(
            'cartItems',
            'subtotal',
            'discount',
            'total',
            'appliedPromocode',
            'bonusDiscount',
            'useBonus',
            'maxBonusUse'
        ));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->quantity
        ]);

        $cart = $this->getCart();
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;
            if ($newQuantity <= $product->quantity) {
                $cartItem->update(['quantity' => $newQuantity]);
            } else {
                return back()->with('error', 'Недостаточно товара на складе');
            }
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity
            ]);
        }

        $cartCount = $cart->items()->sum('quantity');
        session(['cart_count' => $cartCount]);

        return redirect()->route('cart')->with('success', 'Товар добавлен в корзину');
    }

    public function update(Request $request, CartItem $item)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $item->product->quantity
        ]);

        $item->update(['quantity' => $request->quantity]);

        $cart = $item->cart;
        $cartItems = $cart->items()->with('product')->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        $cartCount = $cartItems->sum('quantity');
        session(['cart_count' => $cartCount]);


        $total = $subtotal;

        return response()->json([
            'success' => true,
            'cart_count' => $cartCount,
            'subtotal' => $subtotal,
            'total' => $total,
            'discount' => $discount ?? 0,
            'bonus_discount' => $bonusDiscount ?? 0,
        ]);
    }

    public function remove(CartItem $item)
    {
        $item->delete();
        $cartCount = $item->cart->items()->sum('quantity');
        session(['cart_count' => $cartCount]);

        if (request()->ajax() || request()->wantsJson()) {
            $total = $item->cart->items()->get()->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });
            return response()->json([
                'success' => true,
                'cart_count' => $cartCount,
                'total' => $total,
            ]);
        }

        return redirect()->route('cart')->with('success', 'Товар удален из корзины');
    }

    public function applyPromocode(Request $request)
    {
        $request->validate([
            'promocode' => 'required|string'
        ]);

        $promocode = Promocode::where('code', strtoupper($request->promocode))->first();

        if (!$promocode) {
            return back()->with('error', 'Промокод не найден');
        }

        if (!$promocode->isValid()) {
            return back()->with('error', 'Промокод недействителен');
        }

        session(['promocode' => $promocode->code]);
        return back()->with('success', 'Промокод применён! Скидка ' . $promocode->discount . '%');
    }

    public function removePromocode()
    {
        session()->forget('promocode');
        return back()->with('success', 'Промокод удалён');
    }

    public function applyBonuses(Request $request)
    {
        $request->validate([
            'use_bonus' => 'required|boolean'
        ]);

        if ($request->use_bonus) {
            $cart = $this->getCart();
            $cartItems = $cart->items()->with('product')->get();
            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });

            $user = auth()->user();
            $maxBonus = $user->getMaxBonusUsage($subtotal);

            if ($maxBonus > 0) {
                session(['use_bonus' => true, 'bonus_amount' => $maxBonus]);
                return back()->with('success', 'Бонусы применены! Скидка ' . number_format($maxBonus, 0) . ' ₽');
            } else {
                return back()->with('error', 'Недостаточно бонусов для оплаты');
            }
        } else {
            session()->forget(['use_bonus', 'bonus_amount']);
            return back()->with('success', 'Бонусы отключены');
        }
    }

    public function checkout(Request $request)
    {
        $cart = $this->getCart();
        $cartItems = $cart->items()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Корзина пуста');
        }

        $request->validate([
            'delivery_method' => 'required|in:delivery,pickup',
            'address' => 'required_if:delivery_method,delivery|nullable|string',
            'payment_method' => 'required|in:card,cash',
            'delivery_date' => 'nullable|date|after:today',
        ]);

        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        $discount = 0;
        $promocodeCode = null;

        if (session()->has('promocode')) {
            $promocode = Promocode::where('code', session('promocode'))->first();
            if ($promocode && $promocode->isValid()) {
                $discount = $promocode->applyDiscount($subtotal);
                $promocodeCode = $promocode->code;
                $promocode->increment('used_count');
            }
            session()->forget('promocode');
        }

        $deliveryPrice = $request->delivery_method == 'delivery' ? 200 : 0;

        $bonusUsed = 0;
        $usedBonus = false;

        if (session('use_bonus') && auth()->check()) {
            $user = auth()->user();
            $maxBonusFromSubtotal = floor($subtotal * 0.1);
            $bonusUsed = min($maxBonusFromSubtotal, $user->bonus_balance);
            if ($bonusUsed > 0) {
                $user->deductBonus($bonusUsed);
                $usedBonus = true;
            }
            session()->forget(['use_bonus', 'bonus_amount']);
        }

        $total = $subtotal - $discount - $bonusUsed + $deliveryPrice;

        $bonusEarned = 0;
        if (!$usedBonus && auth()->check()) {
            $bonusEarned = floor($subtotal * 0.05);
            $bonusEarned = min($bonusEarned, 500);
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'status' => 'pending',
            'total' => $total,
            'delivery_method' => $request->delivery_method,
            'address' => $request->delivery_method == 'delivery' ? $request->address : null,
            'delivery_date' => $request->delivery_date,
            'payment_method' => $request->payment_method,
            'promocode' => $promocodeCode,
            'discount' => $discount,
            'bonus_used' => $bonusUsed,
            'bonus_earned' => $bonusEarned,
        ]);

        foreach ($cartItems as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
            ]);

            $product = $item->product;
            $product->quantity -= $item->quantity;
            $product->save();
        }

        $cart->items()->delete();
        session(['cart_count' => 0]);

        $message = 'Заказ #' . $order->id . ' успешно оформлен!';
        if ($discount > 0) $message .= ' Скидка по промокоду: ' . number_format($discount, 0) . ' ₽.';
        if ($bonusUsed > 0) $message .= ' Использовано бонусов: ' . number_format($bonusUsed, 0) . ' ₽.';
        if ($bonusEarned > 0) $message .= ' Начислено бонусов: ' . number_format($bonusEarned, 0) . ' ₽.';
        if ($usedBonus && $bonusEarned == 0) $message .= ' Бонусы за этот заказ не начисляются, так как вы использовали бонусы.';

        return redirect()->route('my-orders')->with('success', $message);
    }

    private function getCart()
    {
        if (Auth::check()) {
            $cart = Cart::firstOrCreate([
                'user_id' => Auth::id()
            ]);
        } else {
            $sessionId = Session::getId();
            $cart = Cart::firstOrCreate([
                'session_id' => $sessionId
            ]);
        }

        return $cart;
    }
}
