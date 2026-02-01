<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Merge guest cart to user cart
            $this->mergeGuestCart();

            $allowedRedirects = ['checkout.index', 'cart.index', 'orders.index'];
            if ($request->filled('redirect') && in_array($request->redirect, $allowedRedirects)) {
                return redirect()->route($request->redirect)
                    ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
            }

            return redirect()->intended(route('products.index'))
                ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        // Merge guest cart to user cart
        $this->mergeGuestCart();

        return redirect()->route('products.index')
            ->with('success', 'Welcome to SPStore, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('products.index')
            ->with('success', 'You have been signed out.');
    }

    /**
     * Merge guest cart items to user cart after login/register.
     */
    private function mergeGuestCart(): void
    {
        $sessionId = Session::getId();
        $userId = Auth::id();

        if (!$userId) {
            return;
        }

        $guestCartItems = Cart::where('session_id', $sessionId)
            ->whereNull('user_id')
            ->get();

        foreach ($guestCartItems as $guestItem) {
            $existingItem = Cart::where('user_id', $userId)
                ->where('product_id', $guestItem->product_id)
                ->first();

            if ($existingItem) {
                // Add quantities, respect stock limit
                $newQuantity = min(
                    $existingItem->quantity + $guestItem->quantity,
                    $guestItem->product->stock_quantity
                );
                $existingItem->update(['quantity' => $newQuantity]);
                $guestItem->delete();
            } else {
                // Transfer guest item to user
                $guestItem->update([
                    'user_id' => $userId,
                    'session_id' => null,
                ]);
            }
        }
    }
}
