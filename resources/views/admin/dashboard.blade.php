<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Laporan Katering') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-sm text-gray-500 uppercase font-bold">Total Penjualan (Omzet)</div>
                    <div class="text-2xl font-bold text-gray-800">Rp {{ number_format($omzet, 0, ',', '.') }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="text-sm text-gray-500 uppercase font-bold">Total Biaya/Pengeluaran</div>
                    <div class="text-2xl font-bold text-gray-800">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-sm text-gray-500 uppercase font-bold">Keuntungan Bersih</div>
                    <div class="text-2xl font-bold text-green-600">Rp {{ number_format($keuntungan, 0, ',', '.') }}</div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>