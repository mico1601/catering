<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Expense;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Ambil tanggal dari input user, jika tidak ada pakai tanggal hari ini
        $tanggal = $request->input('date', date('Y-m-d'));

        // Hitung Omzet berdasarkan tanggal terpilih
        $omzet = \App\Models\Order::where('status', 'paid')
            ->whereDate('created_at', $tanggal)
            ->sum('total_price');

        // Hitung Pengeluaran berdasarkan tanggal terpilih
        $pengeluaran = \App\Models\Expense::whereDate('expense_date', $tanggal)
            ->sum('amount');

        $keuntungan = $omzet - $pengeluaran;

        return view('admin.dashboard', compact('omzet', 'pengeluaran', 'keuntungan'));
    }
}

