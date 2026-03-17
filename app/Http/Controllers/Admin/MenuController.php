<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Menampilkan daftar menu di Dashboard
    public function index()
    {
        $menus = Menu::all();
        return view('admin.menus.index', compact('menus'));
    }

    // Menyimpan menu baru ke Database
    public function store(Request $request)
    {
        // 1. Validasi pastikan 'image' masuk
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Ubah jadi 'required' untuk ngetes
        ]);

        // 2. Ambil semua input kecuali image
        $data = $request->all();

        // 3. Logika Upload
        if ($request->hasFile('image')) {
            // Simpan file ke folder: storage/app/public/menus
            $file = $request->file('image');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->storeAs('menus', $nama_file, 'public');

            // MASUKKAN NAMA FILE KE DATABASE
            $data['image'] = 'menus/' . $nama_file;
        }

        // 4. Simpan ke database
        \App\Models\Menu::create($data);

        return redirect()->back()->with('success', 'Menu berhasil ditambah!');
    }

    // Menampilkan halaman form edit
    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    // Menangani proses simpan perubahan
    // public function update(Request $request, Menu $menu)
    // {
    //     $request->validate([
    //         'name' => 'required',
    //         'price' => 'required|numeric',
    //         'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    //     ]);

    //     $data = $request->all();

    //     if ($request->hasFile('image')) {
    //         // Hapus foto lama jika ada agar tidak memenuhi memori
    //         if ($menu->image) {
    //             \Storage::disk('public')->delete($menu->image);
    //         }

    //         $path = $request->file('image')->store('menus', 'public');
    //         $data['image'] = $path;
    //     }

    //     $menu->update($data);

    //     return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui!');
    // }

    // Menghapus menu
    // Fungsi Hapus (Destroy)
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->back()->with('success', 'Menu berhasil dihapus!');
    }

    // // CUKUP SATU SAJA FUNGSI EDIT
    // public function edit(Menu $menu)
    // {
    //     return view('admin.menus.edit', compact('menu'));
    // }

    // AKTIFKAN FUNGSI UPDATE (Hapus tanda // jika masih ada)
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Hapus foto lama agar tidak nyampah di storage
            if ($menu->image) {
                \Storage::disk('public')->delete($menu->image);
            }
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    // Memproses perubahan data ke Database
    // public function update(Request $request, Menu $menu)
    // {
    //     $request->validate([
    //         'name' => 'required',
    //         'price' => 'required|numeric',
    //         'description' => 'nullable',
    //     ]);

    //     $menu->update($request->all());

    //     return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui!');
    // }
}