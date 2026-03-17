<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-4">Keranjang Belanja</h2>

                @if(session('cart') && count(session('cart')) > 0)
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">Menu</th>
                                <th class="py-2">Harga</th>
                                <th class="py-2">Jumlah</th>
                                <th class="py-2">Subtotal</th>
                                <th class="py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0 @endphp
                            @foreach(session('cart') as $id => $details)
                                @php $total += $details['price'] * $details['quantity'] @endphp
                                <tr class="border-b">
                                    <td class="py-4">{{ $details['name'] }}</td>
                                    <td class="py-4">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                    <td class="py-4">{{ $details['quantity'] }}</td>
                                    <td class="py-4">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</td>
                                    <td class="py-4">
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-6 flex justify-between items-center">
                        <div class="text-xl font-bold">
                            Total: <span class="text-orange-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg font-bold transition">
                            Lanjut ke Pembayaran
                        </a>
                    </div>
                @else
                    <div class="text-center py-10">
                        <p class="text-gray-500 mb-4">Keranjang Anda masih kosong.</p>
                        <a href="{{ route('dashboard') }}" class="text-orange-500 font-bold hover:underline">Lihat Menu Masakan</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>