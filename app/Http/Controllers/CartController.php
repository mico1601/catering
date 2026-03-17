<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
class CartController extends Controller
{
    // Tambah menu ke keranjang (Session)


    public function addToCart(Request $request, $id) // Tambahkan Request $request
    {
        $menu = Menu::findOrFail($id);
        $quantity = $request->input('quantity', 1); // Ambil qty dari modal, default 1

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                "name" => $menu->name,
                "quantity" => $quantity,
                "price" => $menu->price,
                "image" => $menu->image
            ];
        }

        session()->put('cart', $cart);

        if (Auth::check()) {
            Cart::updateOrCreate(
                ['user_id' => Auth::id(), 'menu_id' => $id],
                ['quantity' => $cart[$id]['quantity']]
            );
        }

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Menu berhasil dihapus dari keranjang!');
    }

    // Tampilkan isi keranjang
    public function index()
    {
        return view('cart.index');
    }
}