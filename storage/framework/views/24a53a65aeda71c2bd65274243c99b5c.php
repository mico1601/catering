<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MICO Catering - Lezat & Higienis</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        /* Menghilangkan panah atas/bawah di Chrome, Safari, Edge, dan Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Menghilangkan panah di Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body class="bg-slate-50 font-sans">
    <!-- Notif Masukkan Keranjang -->
    <?php if(session('success')): ?>
        <div id="notif-landing" class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-md px-4">
            <div
                class="bg-orange-500 text-white p-4 rounded-lg shadow-xl flex items-center justify-between border-2 border-white">
                <div class="flex items-center">
                    <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <p class="font-bold"><?php echo e(session('success')); ?></p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()"
                    class="text-white ml-4 font-bold text-xl">&times;</button>
            </div>
        </div>

        <script>
            setTimeout(() => {
                const notif = document.getElementById('notif-landing');
                if (notif) {
                    notif.style.transition = "all 0.5s ease";
                    notif.style.opacity = "0";
                    notif.style.transform = "translate(-50%, -20px)";
                    setTimeout(() => notif.remove(), 500);
                }
            }, 3000);
        </script>
    <?php endif; ?>
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-2xl font-black text-orange-600 tracking-tighter">MICO<span
                    class="text-slate-800">CATERING</span></div>
            <div class="flex items-center gap-4">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(url('/dashboard')); ?>"
                        class="bg-orange-600 text-white px-6 py-2 rounded-full font-bold shadow-lg shadow-orange-200">
                        Dashboard Saya
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>"
                        class="bg-orange-600 text-white px-6 py-2 rounded-full font-bold shadow-lg shadow-orange-200">
                        Masuk / Daftar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <header class="relative overflow-hidden bg-white pt-16 pb-32">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-orange-600 font-bold tracking-widest uppercase text-sm">Pilihan Keluarga
                    Indonesia</span>
                <h1 class="text-6xl font-extrabold text-slate-900 leading-tight mt-4">Sajian Lezat untuk <span
                        class="text-orange-600">Momen Spesial</span> Anda.</h1>
                <p class="text-lg text-slate-600 mt-6 mb-10">Menyediakan katering harian, prasmanan, hingga nasi box
                    dengan bahan berkualitas dan rasa yang autentik.</p>
                <a href="https://wa.me/62812345678"
                    class="inline-flex items-center bg-green-500 text-white px-8 py-4 rounded-2xl font-bold text-lg hover:bg-green-600 transition transform hover:-translate-y-1">
                    Order via WhatsApp
                </a>
            </div>
            <div class="relative">
                <div class="absolute -inset-4 bg-orange-100 rounded-full blur-3xl opacity-50"></div>
                <img src="https://images.unsplash.com/photo-1547573854-74d2a71d0826?auto=format&fit=crop&q=80&w=800"
                    class="relative rounded-3xl shadow-2xl rotate-2" alt="Catering Food">
            </div>
        </div>
    </header>
    <section id="menu" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-slate-900">Menu Andalan Kami</h2>
                <p class="text-slate-500 mt-4">Pilihan paket katering terbaik untuk kepuasan Anda.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-slate-100">
                        <?php if($menu->image): ?>
                            <img src="<?php echo e(asset('storage/' . $menu->image)); ?>" alt="<?php echo e($menu->name); ?>"
                                class="w-full h-48 object-cover">
                        <?php else: ?>
                            <img src="https://placehold.co/600x400?text=No+Image" class="w-full h-48 object-cover">
                        <?php endif; ?>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-slate-900 mb-1"><?php echo e($menu->name); ?></h3>

                            <?php if($menu->description): ?>
                                <p class="text-slate-500 text-sm mb-4 leading-relaxed">
                                    <?php echo e($menu->description); ?>

                                </p>
                            <?php endif; ?>

                            <div class="flex justify-between items-center">
                                <p class="text-orange-600 font-bold">
                                    Rp <?php echo e(number_format($menu->price, 0, ',', '.')); ?>

                                </p>
                            </div>
                            <form action="<?php echo e(route('cart.add', $menu->id)); ?>" method="POST" class="mt-4">
                                <?php echo csrf_field(); ?>
                                <button type="button"
                                    onclick="openCartModal('<?php echo e($menu->id); ?>', '<?php echo e($menu->name); ?>', '<?php echo e($menu->price); ?>')"
                                    class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded-lg flex items-center justify-center space-x-2 transition shadow-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <span>Tambah ke Keranjang</span>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12 text-slate-900">3 Langkah Mudah Pesan di Mico Catering</h2>
            <div class="grid md:grid-cols-3 gap-12 text-center">
                <div class="space-y-4">
                    <div
                        class="w-16 h-16 bg-orange-600 text-white rounded-2xl flex items-center justify-center text-2xl font-bold mx-auto shadow-lg shadow-orange-200">
                        1</div>
                    <h3 class="text-xl font-bold">Pilih Menu</h3>
                    <p class="text-slate-500">Lihat katalog menu kami yang lezat dan higienis.</p>
                </div>
                <div class="space-y-4">
                    <div
                        class="w-16 h-16 bg-orange-600 text-white rounded-2xl flex items-center justify-center text-2xl font-bold mx-auto shadow-lg shadow-orange-200">
                        2</div>
                    <h3 class="text-xl font-bold">Konfirmasi</h3>
                    <p class="text-slate-500">Hubungi kami via WhatsApp untuk detail acara & jumlah porsi.</p>
                </div>
                <div class="space-y-4">
                    <div
                        class="w-16 h-16 bg-orange-600 text-white rounded-2xl flex items-center justify-center text-2xl font-bold mx-auto shadow-lg shadow-orange-200">
                        3</div>
                    <h3 class="text-xl font-bold">Sajian Diantar</h3>
                    <p class="text-slate-500">Pesanan dikirim tepat waktu dan siap dinikmati tamu Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 leading-tight">Siap Untuk Memesan?</h2>
                <p class="text-slate-500 mt-2">Pilih metode pembayaran instan Anda dan masuk ke sistem kami.</p>
            </div>

            <div class="flex flex-wrap gap-4 justify-center">
                <a href="<?php echo e(route('login')); ?>"
                    class="group flex items-center gap-3 px-6 py-3 bg-slate-50 border border-slate-200 rounded-2xl hover:border-orange-500 hover:bg-orange-50 transition-all duration-300 shadow-sm">
                    <div
                        class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:scale-110 transition">
                        <span class="text-orange-600 font-black text-xs">QRIS</span>
                    </div>
                    <span class="font-bold text-slate-700 group-hover:text-orange-600">Bayar via QRIS</span>
                </a>

                <a href="<?php echo e(route('login')); ?>"
                    class="group flex items-center gap-3 px-6 py-3 bg-slate-50 border border-slate-200 rounded-2xl hover:border-blue-500 hover:bg-blue-50 transition-all duration-300 shadow-sm">
                    <div
                        class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:scale-110 transition">
                        <span class="text-blue-600 font-black text-xs">VA</span>
                    </div>
                    <span class="font-bold text-slate-700 group-hover:text-blue-600">Virtual Account</span>
                </a>

                <a href="<?php echo e(route('login')); ?>"
                    class="group flex items-center gap-3 px-6 py-3 bg-slate-50 border border-slate-200 rounded-2xl hover:border-purple-500 hover:bg-purple-50 transition-all duration-300 shadow-sm">
                    <div
                        class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:scale-110 transition">
                        <span class="text-purple-600 font-black text-xs">PAY</span>
                    </div>
                    <span class="font-bold text-slate-700 group-hover:text-purple-600">E-Wallet</span>
                </a>
            </div>
        </div>
    </section>

    <section class="py-24 bg-orange-600">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-extrabold text-white">Apa Kata Mereka?</h2>
                <p class="text-orange-100 mt-4 text-lg font-medium">Ribuan acara telah kami meriahkan dengan hidangan
                    spesial.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/20 text-white">
                    <p class="italic mb-6 text-lg">"Nasi Liwetnya juara banget! Tamu undangan di acara pernikahan saya
                        semua memuji rasanya. Pelayanan sangat tepat waktu."</p>
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-orange-200 rounded-full flex items-center justify-center font-bold text-orange-800">
                            S</div>
                        <div>
                            <p class="font-bold uppercase tracking-wide">Siti Aminah</p>
                            <p class="text-sm text-orange-200">Ibu Rumah Tangga</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/20 text-white">
                    <p class="italic mb-6 text-lg">"Order nasi box untuk kantor 100 porsi, semua konsisten rasanya.
                        Packing sangat rapi dan terlihat mewah."</p>
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-orange-200 rounded-full flex items-center justify-center font-bold text-orange-800">
                            A</div>
                        <div>
                            <p class="font-bold uppercase tracking-wide">Andi Wijaya</p>
                            <p class="text-sm text-orange-200">Manager HRD</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/20 text-white">
                    <p class="italic mb-6 text-lg">"Harga bersaing tapi kualitas premium. Adminnya fast respon dan
                        sangat membantu saat konsultasi budget."</p>
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-orange-200 rounded-full flex items-center justify-center font-bold text-orange-800">
                            R</div>
                        <div>
                            <p class="font-bold uppercase tracking-wide">Rina Pratama</p>
                            <p class="text-sm text-orange-200">Event Organizer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-slate-900 mb-12">Pertanyaan Umum</h2>
            <div class="space-y-6">
                <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                    <h4 class="font-bold text-slate-900 mb-2">Berapa minimal pemesanan?</h4>
                    <p class="text-slate-600">Minimal pemesanan untuk Nasi Box adalah 20 porsi, sedangkan untuk
                        Prasmanan minimal 50 porsi.</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                    <h4 class="font-bold text-slate-900 mb-2">Apakah bisa custom menu?</h4>
                    <p class="text-slate-600">Tentu! Silakan hubungi admin kami melalui WhatsApp untuk menyesuaikan menu
                        dengan selera dan budget Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-slate-900 mb-8">Dapur & Penyajian Kami</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <img src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&q=80&w=400"
                    class="rounded-2xl h-48 w-full object-cover shadow-md hover:opacity-80 transition" alt="Dapur">

                <img src="<?php echo e(asset('images/packaging.jpg')); ?>" class="rounded-2xl h-48 w-full object-cover shadow-md"
                    alt="Packaging">
                <img src="https://images.unsplash.com/photo-1530554764233-e79e16c91d08?auto=format&fit=crop&q=80&w=400"
                    class="rounded-2xl h-48 w-full object-cover shadow-md hover:opacity-80 transition" alt="Bahan Baku">

                <img src="https://images.unsplash.com/photo-1541544741938-0af808871cc0?auto=format&fit=crop&q=80&w=400"
                    class="rounded-2xl h-48 w-full object-cover shadow-md hover:opacity-80 transition" alt="Penyajian">
            </div>
        </div>
    </section>

    <!-- Modal Tambah Pesanan Ke keranjang -->
    <div id="cartModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-sm w-full transform transition-all p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-2" id="modalMenuName">Nama Menu</h3>
            <p class="text-orange-600 font-semibold mb-4" id="modalMenuPrice">Rp 0</p>

            <form id="cartForm" action="" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tentukan Jumlah Pesanan:</label>
                    <div class="flex items-center border rounded-lg w-32">
                        <button type="button" onclick="changeQty(-1)"
                            class="px-3 py-2 text-gray-600 hover:bg-gray-100 font-bold">-</button>

                        <input type="number" name="quantity" id="qtyInput" value="4"
                            class="w-full text-center border-none focus:ring-0 font-bold appearance-none">

                        <button type="button" onclick="changeQty(1)"
                            class="px-3 py-2 text-gray-600 hover:bg-gray-100 font-bold">+</button>
                    </div>
                </div>

                <div class="flex space-x-3">
                    <button type="button" onclick="closeCartModal()"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 rounded-lg">Batal</button>
                    <button type="submit"
                        class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 rounded-lg">Tambahkan</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function openCartModal(id, name, price) {
            console.log("Membuka modal untuk ID:", id); // Cek di F12 (Console) browser

            const modal = document.getElementById('cartModal');
            const form = document.getElementById('cartForm');

            // Set konten modal
            document.getElementById('modalMenuName').innerText = name;
            document.getElementById('modalMenuPrice').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
            document.getElementById('qtyInput').value = 1;

            // Set alamat tujuan form
            form.action = "/add-to-cart/" + id;

            // Tampilkan modal
            modal.classList.remove('hidden');
            modal.classList.add('flex'); // Paksa jadi flex agar muncul ke tengah
        }

        function closeCartModal() {
            const modal = document.getElementById('cartModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function changeQty(amount) {
            // Mengambil elemen input berdasarkan ID 'qtyInput'
            const input = document.getElementById('qtyInput');
            let current = parseInt(input.value);

            // Menghitung jumlah baru
            let newValue = current + amount;

            // Memastikan jumlah tidak kurang dari 1
            if (newValue >= 1) {
                input.value = newValue;
            }
        }
    </script>

    <footer class="bg-slate-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="text-2xl font-black mb-4">MICO<span class="text-orange-500">CATERING</span></div>
            <p class="text-slate-400 mb-8">Jl. Mawar No. 123, Kota Anda. Hubungi kami: 0812-3456-7890</p>
            <div class="border-t border-slate-800 pt-8 text-sm text-slate-500">
                &copy; 2026 MICO Catering. All rights reserved.
            </div>
        </div>
    </footer>
</body>

</html><?php /**PATH D:\mico otodidak\laravel\IRFAN\catering-app\resources\views/welcome.blade.php ENDPATH**/ ?>