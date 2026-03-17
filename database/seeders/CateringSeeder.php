<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Order;
use App\Models\Expense;
use App\Models\Menu;

class CateringSeeder extends Seeder
{
    public function run(): void
    {
        // Cek dulu apakah admin sudah ada, kalau belum baru buat
        // Ini mencegah error "Duplicate entry"
        $admin = User::updateOrCreate(
        ['email' => 'admin@mail.com'],
        [
            'name' => 'Admin Katering',
            'password' => bcrypt('password'),
        ]
    );

        User::updateOrCreate(
            ['email' => 'admin@mail.com'],
            [
                'name' => 'Admin Katering',
                'password' => bcrypt('password'),
            ]
        );

        Menu::create([
            'name' => 'Paket Nasi Liwet',
            'price' => 25000,
            'description' => 'Menu andalan'
        ]);

        Expense::create([
            'description' => 'Beli Bumbu',
            'amount' => 50000,
            'expense_date' => now(),
        ]);

        Order::create([
            'user_id' => $admin->id,
            'total_price' => 250000, 
            'status' => 'paid',      
            'payment_method' => 'cash'
        ]);
    }
}