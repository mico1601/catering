<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            $finduser = User::where('email', $user->email)->first();

            if ($finduser) {
                $finduser->update(['google_id' => $user->id]);
                Auth::login($finduser);
                $currentUser = $finduser; // Simpan untuk tarik cart nanti
            } else {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id' => $user->id,
                    'password' => bcrypt('123456dummy'),
                    'usertype' => 'user',
                ]);

                Auth::login($newUser);
                $currentUser = $newUser; // Simpan untuk tarik cart nanti
            }

            // --- MULAI KODE BARU: TARIK KERANJANG DARI DATABASE ---
            $savedCart = \App\Models\Cart::where('user_id', $currentUser->id)->get();
            $cart = [];

            foreach ($savedCart as $item) {
                // Pastikan relasi 'menu' sudah ada di Model Cart
                $cart[$item->menu_id] = [
                    "name" => $item->menu->name,
                    "quantity" => $item->quantity,
                    "price" => $item->menu->price,
                    "image" => $item->menu->image
                ];
            }

            if (!empty($cart)) {
                session()->put('cart', $cart);
            }
            // --- SELESAI KODE BARU ---

            return redirect()->to('/dashboard');

        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}