<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        $cart = session('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            if (isset($item['price']) && isset($item['quantity'])) {
                $total += $item['price'] * $item['quantity'];
            }
        }
        
        Log::info('Cart index', ['items' => count($cart), 'total' => $total]);
        
        return view('cart.index', compact('cart', 'total'));
    }

    /**
     * Add item to cart - PERBAIKI METHOD SIGNATURE
     * Hanya menerima Request dan ID dari route
     */
    public function add(Request $request, $id) // PERBAIKAN: tambah parameter $id
    {
        Log::info('Cart add request', [
            'id' => $id,
            'ajax' => $request->ajax(),
            'all_data' => $request->all()
        ]);

        try {
            // Validasi ID
            if (!is_numeric($id) || $id <= 0) {
                throw new \Exception('ID menu tidak valid');
            }

            // Cari menu
            $menu = Menu::find($id);
            
            if (!$menu) {
                Log::warning('Menu not found', ['id' => $id]);
                
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Menu tidak ditemukan',
                        'count' => count(session('cart', []))
                    ], 404);
                }
                
                return redirect()->back()->with('error', 'Menu tidak ditemukan!');
            }

            // Dapatkan atau inisialisasi cart
            $cart = $request->session()->get('cart', []);
            
            Log::info('Current cart before update', ['cart' => $cart]);

            // Update atau tambah item
            if (isset($cart[$id])) {
                $cart[$id]['quantity']++;
            } else {
                $cart[$id] = [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'description' => $menu->description,
                    'price' => (int) $menu->price,
                    'quantity' => 1,
                    'image' => $menu->image ?? 'default.png',
                    'category' => $menu->category->name ?? 'Uncategorized'
                ];
            }

            // Simpan ke session
            $request->session()->put('cart', $cart);
            
            Log::info('Cart after update', [
                'cart' => $cart,
                'count' => count($cart)
            ]);

            // Response untuk AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $menu->name . ' berhasil ditambahkan ke keranjang',
                    'count' => count($cart),
                    'cart' => $cart
                ]);
            }

            // Response untuk non-AJAX
            return redirect()->back()
                ->with('success', $menu->name . ' berhasil ditambahkan ke keranjang!')
                ->with('cart_count', count($cart));

        } catch (\Exception $e) {
            Log::error('Cart add error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            $errorMessage = 'Terjadi kesalahan: ' . $e->getMessage();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                    'count' => count(session('cart', []))
                ], 500);
            }

            return redirect()->back()->with('error', $errorMessage);
        }
    }

    /**
     * Remove item from cart - PERBAIKI NAMA METHOD DARI remove() JADI destroy()
     * atau perbaiki route
     */
    public function remove($id) // GANTI remove() -> destroy() atau update route
    {
        try {
            $cart = session()->get('cart', []);
            
            if (isset($cart[$id])) {
                $itemName = $cart[$id]['name'];
                unset($cart[$id]);
                session()->put('cart', $cart);
                
                Log::info('Item removed from cart', ['id' => $id, 'name' => $itemName]);
                
                return redirect()->back()->with('success', $itemName . ' berhasil dihapus dari keranjang!');
            }
            
            return redirect()->back()->with('error', 'Item tidak ditemukan di keranjang!');
            
        } catch (\Exception $e) {
            Log::error('Cart remove error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus item: ' . $e->getMessage());
        }
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'quantity' => 'required|numeric|min:1|max:99'
            ]);
            
            $cart = session()->get('cart', []);
            
            if (isset($cart[$id])) {
                $cart[$id]['quantity'] = (int) $request->quantity;
                session()->put('cart', $cart);
                
                Log::info('Cart updated', ['id' => $id, 'quantity' => $request->quantity]);
                
                return redirect()->back()->with('success', 'Kuantitas berhasil diperbarui!');
            }
            
            return redirect()->back()->with('error', 'Item tidak ditemukan di keranjang!');
            
        } catch (\Exception $e) {
            Log::error('Cart update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui kuantitas: ' . $e->getMessage());
        }
    }

    /**
     * Clear cart.
     */
    public function clear()
    {
        try {
            session()->forget('cart');
            Log::info('Cart cleared');
            
            return redirect()->route('cart.index')->with('success', 'Keranjang berhasil dikosongkan!');
        } catch (\Exception $e) {
            Log::error('Cart clear error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengosongkan keranjang: ' . $e->getMessage());
        }
    }

    /**
     * Get cart count.
     */
    public function count()
    {
        $cart = session('cart', []);
        $count = count($cart);
        
        Log::info('Cart count', ['count' => $count]);
        
        return response()->json([
            'count' => $count,
            'cart' => $cart
        ]);
    }
}