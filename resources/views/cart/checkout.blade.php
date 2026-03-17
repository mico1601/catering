<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-4 text-orange-600">Konfirmasi Pesanan</h2>
                
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="mb-4">
                                <label class="block text-gray-700">Nomor Telepon/WA</label>
                                <input type="text" name="phone" class="w-full rounded-lg border-gray-300" required placeholder="0812xxxx">
                            </div>
                            <div class="mb-4">
                                <label class="block text-gray-700">Alamat Lengkap Pengiriman</label>
                                <textarea name="address" class="w-full rounded-lg border-gray-300" rows="4" required placeholder="Jalan... No... Kota..."></textarea>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl">
                            <h3 class="font-bold mb-2">Ringkasan Belanja</h3>
                            @php $total = 0 @endphp
                            @foreach(session('cart') as $id => $details)
                                @php $total += $details['price'] * $details['quantity'] @endphp
                                <div class="flex justify-between text-sm mb-2">
                                    <span>{{ $details['name'] }} (x{{ $details['quantity'] }})</span>
                                    <span>Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                            <hr class="my-2">
                            <div class="flex justify-between font-bold text-lg text-orange-600">
                                <span>Total Bayar</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <button type="submit" class="w-full mt-4 bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition">
                                PESAN SEKARANG
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>