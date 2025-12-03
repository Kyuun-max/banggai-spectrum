<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function cart()
    {
        $cart = session()->get('cart', []);
        $products = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product && $product->isAvailable()) {
                $product->cart_quantity = $item['quantity'];
                $products[] = $product;
                $total += $product->price * $item['quantity'];
            }
        }

        return view('orders.cart', compact('products', 'total'));
    }

    public function addToCart(Request $request, Product $product)
    {
        if (!$product->isAvailable()) {
            return back()->with('error', 'Produk tidak tersedia');
        }

        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        if (isset($cart[$product->id])) {
            $newQuantity = $cart[$product->id]['quantity'] + $quantity;
            if ($newQuantity > $product->stock) {
                return back()->with('error', 'Stok tidak mencukupi');
            }
            $cart[$product->id]['quantity'] = $newQuantity;
        } else {
            if ($quantity > $product->stock) {
                return back()->with('error', 'Stok tidak mencukupi');
            }
            $cart[$product->id] = [
                'quantity' => $quantity,
                'name' => $product->name,
                'price' => $product->price
            ];
        }

        session()->put('cart', $cart);
        
        return back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function updateCart(Request $request, Product $product)
    {
        $quantity = $request->input('quantity', 1);

        if ($quantity <= 0) {
            return $this->removeFromCart($product);
        }

        if ($quantity > $product->stock) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        $cart = session()->get('cart', []);
        
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $quantity;
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Keranjang diperbarui');
    }

    public function removeFromCart(Product $product)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Produk dihapus dari keranjang');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang kosong');
        }

        return view('orders.checkout');
    }

    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string',
            'shipping_postal_code' => 'required|string',
            'payment_method' => 'required|in:midtrans,manual'
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return back()->with('error', 'Keranjang kosong');
        }

        // Cek stok
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product || $product->stock < $item['quantity']) {
                return back()->with('error', "Stok {$product->name} tidak mencukupi");
            }
        }

        // Hitung total
        $total = 0;
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            $total += $product->price * $item['quantity'];
        }

        // Buat order
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_amount' => $total,
            'status' => Order::STATUS_PENDING,
            'shipping_address' => $validated['shipping_address'],
            'shipping_city' => $validated['shipping_city'],
            'shipping_postal_code' => $validated['shipping_postal_code'],
            'payment_method' => $validated['payment_method']
        ]);

        // Buat order items dan kurangi stok
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            
            $order->items()->create([
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'price' => $product->price,
                'subtotal' => $product->price * $item['quantity']
            ]);

            // Kurangi stok
            $product->decrement('stock', $item['quantity']);
        }

        // Kosongkan keranjang
        session()->forget('cart');

        if ($validated['payment_method'] === 'midtrans') {
            return redirect()->route('payment.process', $order);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat');
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order);
        
        return view('orders.show', compact('order'));
    }

    public function index()
    {
        $orders = Auth::user()->orders()->latest()->paginate(10);
        
        return view('orders.index', compact('orders'));
    }

    public function adminIndex()
    {
        Gate::authorize('admin-access');
        
        $orders = Order::with('user')->latest()->paginate(15);
        
        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        Gate::authorize('admin-access');
        
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,shipped,completed,cancelled'
        ]);

        $order->update(['status' => $validated['status']]);
        
        return back()->with('success', 'Status pesanan diperbarui');
    }
}