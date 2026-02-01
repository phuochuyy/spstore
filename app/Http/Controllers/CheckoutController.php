<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = $this->getCartItems();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('info', 'Your cart is empty. Add items to checkout.');
        }

        $subtotal = $cartItems->sum(fn ($item) => $item->product->current_price * $item->quantity);
        $shippingMethods = ShippingMethod::where('is_active', true)->orderBy('sort_order')->get();
        if ($shippingMethods->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'No shipping methods available. Please contact support.');
        }
        $addresses = Auth::user()->addresses()->where('type', 'shipping')->orderBy('is_default', 'desc')->get();

        return view('checkout.index', compact('cartItems', 'subtotal', 'shippingMethods', 'addresses'));
    }

    public function store(Request $request)
    {
        $cartItems = $this->getCartItems();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'use_saved_address' => ['nullable', 'in:1'],
            'address_id' => ['required_if:use_saved_address,1', 'nullable', 'exists:addresses,id'],
            'first_name' => ['required_if:use_saved_address,null', 'nullable', 'string', 'max:255'],
            'last_name' => ['required_if:use_saved_address,null', 'nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email'],
            'address_line_1' => ['required_if:use_saved_address,null', 'nullable', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required_if:use_saved_address,null', 'nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['required_if:use_saved_address,null', 'nullable', 'string', 'max:20'],
            'country' => ['required_if:use_saved_address,null', 'nullable', 'string', 'max:100'],
            'shipping_method_id' => ['required', 'exists:shipping_methods,id'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $user = Auth::user();
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $item->load('product');
            if ($item->product->stock_quantity < $item->quantity) {
                return back()->with('error', "Insufficient stock for {$item->product->name}. Available: {$item->product->stock_quantity}");
            }
            $subtotal += $item->product->current_price * $item->quantity;
        }

        $shippingMethod = ShippingMethod::findOrFail($request->shipping_method_id);
        if (!$shippingMethod->is_active) {
            return back()->with('error', 'Selected shipping method is not available.');
        }

        $shippingAmount = $shippingMethod->calculateCost($subtotal);
        $discountAmount = 0;
        $coupon = null;
        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', $request->coupon_code)->where('is_active', true)->first();
            if ($coupon && $coupon->isValid()) {
                if ($coupon->minimum_amount && $subtotal < $coupon->minimum_amount) {
                    return back()->with('error', "Minimum order amount for this coupon is \$" . number_format($coupon->minimum_amount, 2));
                }
                $discountAmount = $coupon->calculateDiscount($subtotal);
            } else {
                return back()->with('error', 'Invalid or expired coupon code.');
            }
        }

        $totalAmount = $subtotal + $shippingAmount - $discountAmount;
        if ($totalAmount < 0) {
            $totalAmount = 0;
        }

        if ($request->use_saved_address && $request->address_id) {
            $shippingAddress = Address::where('user_id', $user->id)->findOrFail($request->address_id);
        } else {
            $shippingAddress = Address::create([
                'user_id' => $user->id,
                'type' => 'shipping',
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'address_line_1' => $request->address_line_1,
                'address_line_2' => $request->address_line_2,
                'city' => $request->city,
                'state' => $request->state,
                'postal_code' => $request->postal_code,
                'country' => $request->country,
                'is_default' => $user->addresses()->count() === 0,
            ]);
        }

        try {
            DB::beginTransaction();

            $order = Order::create([
                'user_id' => $user->id,
                'email' => $request->email,
                'phone' => $request->phone,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'tax_amount' => 0,
                'shipping_amount' => $shippingAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'shipping_address_id' => $shippingAddress->id,
                'billing_address_id' => $shippingAddress->id,
                'shipping_method_id' => $shippingMethod->id,
                'coupon_id' => $coupon?->id,
                'notes' => $request->notes,
            ]);

            foreach ($cartItems as $item) {
                $product = $item->product;
                $price = $product->current_price;
                $qty = $item->quantity;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'price' => $price,
                    'quantity' => $qty,
                    'subtotal' => $price * $qty,
                ]);
                $product->decrement('stock_quantity', $qty);
            }

            if ($coupon) {
                $coupon->increment('used_count');
            }

            $this->clearCart();

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Unable to place order. Please try again.');
        }

        return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully. Order #' . $order->order_number);
    }

    private function getCartItems()
    {
        return Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();
    }

    private function clearCart(): void
    {
        Cart::where('user_id', Auth::id())->delete();
    }
}
