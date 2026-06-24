<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Cart;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Введите ваш email',
            'email.email' => 'Введите корректный email (например: name@domain.com)',
            'password.required' => 'Введите пароль',
        ]);
        
        $oldSessionId = $request->session()->getId();
        
        if (Auth::attempt($credentials, $request->remember)) {

            $request->session()->regenerate();
            
            $this->mergeCartAfterLogin($oldSessionId);
            
            $userCart = Cart::where('user_id', auth()->id())->first();
            $cartCount = $userCart ? $userCart->items()->sum('quantity') : 0;
            session(['cart_count' => $cartCount]);
            
            return redirect()->intended('/');
        }
        
        return back()->withErrors([
            'email' => 'Неверный email или пароль',
        ])->onlyInput('email');
    }
    
    public function showRegister()
    {
        return view('auth.register');
    }
    
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'agree' => 'accepted',
        ], [
            'name.required' => 'Введите ваше имя',
            'name.max' => 'Имя не должно превышать 255 символов',
            'email.required' => 'Введите ваш email',
            'email.email' => 'Введите корректный email (например: name@domain.com)',
            'email.unique' => 'Этот email уже зарегистрирован',
            'password.required' => 'Введите пароль',
            'password.min' => 'Пароль должен содержать минимум 6 символов',
            'password.confirmed' => 'Пароли не совпадают',
            'phone.max' => 'Номер телефона не должен превышать 20 символов',
            'agree.accepted' => 'Необходимо согласиться на обработку персональных данных',
        ]);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'is_admin' => false,
        ]);
        
        Auth::login($user);
        
        session(['cart_count' => 0]);
        
        return redirect('/');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        session(['cart_count' => 0]);
        
        return redirect('/');
    }
    
    private function mergeCartAfterLogin($sessionId)
    {
        $sessionCart = Cart::where('session_id', $sessionId)->first();
        
        if (!$sessionCart) {
            return;
        }
        
        $userCart = Cart::firstOrCreate([
            'user_id' => auth()->id()
        ]);
        
        foreach ($sessionCart->items as $sessionItem) {
            $existingItem = $userCart->items()->where('product_id', $sessionItem->product_id)->first();
            
            if ($existingItem) {
                $existingItem->quantity += $sessionItem->quantity;
                $existingItem->save();
            } else {
                $userCart->items()->create([
                    'product_id' => $sessionItem->product_id,
                    'quantity' => $sessionItem->quantity,
                ]);
            }
        }
        
        $sessionCart->items()->delete();
        $sessionCart->delete();
        
        $cartCount = $userCart->items()->sum('quantity');
        session(['cart_count' => $cartCount]);
    }
}