<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Notifikasi  -->
    <?php if(session('success')): ?>
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
            x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="mb-6 p-4 bg-green-600 text-white rounded-2xl shadow-lg shadow-green-200 font-bold flex justify-between items-center">

            <div class="flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <?php echo e(session('success')); ?>

            </div>

            <button @click="show = false" class="text-white hover:text-green-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    <?php endif; ?>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>Kelola Menu - Mico Catering</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 font-sans">
    <div class="max-w-4xl mx-auto py-12 px-4">
        <div class="bg-white shadow-2xl rounded-3xl p-8 border border-slate-100">
            <h1 class="text-3xl font-black text-slate-900 mb-8 uppercase tracking-widest">Kelola Menu</h1>

            <form action="<?php echo e(route('menus.store')); ?>" method="POST" enctype="multipart/form-data">
                <class="space-y-6 mb-12 bg-orange-50 p-6 rounded-2xl border border-orange-100">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-orange-900 mb-2">Nama Menu</label>
                            <input type="text" name="name"
                                class="w-full border-none rounded-xl bg-white shadow-sm focus:ring-2 focus:ring-orange-500"
                                placeholder="Contoh: Nasi Liwet" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-orange-900 mb-2">Harga (Rp)</label>
                            <input type="number" name="price"
                                class="w-full border-none rounded-xl bg-white shadow-sm focus:ring-2 focus:ring-orange-500"
                                placeholder="25000" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-orange-900 mb-2">Foto Menu</label>
                            <input type="file" name="image"
                                class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-orange-100 file:text-orange-700 hover:file:bg-orange-200">
                        </div>
                    </div>
                    <button type="submit"
                        class="w-full bg-orange-600 text-white font-bold py-3 rounded-xl hover:bg-orange-700 transition shadow-lg shadow-orange-200">
                        SIMPAN MENU BARU
                    </button>
            </form>

            <div class="overflow-hidden rounded-2xl border border-slate-100">
                <table class="w-full text-left bg-white">
                    <thead class="bg-slate-900 text-white text-xs uppercase font-bold">
                        <tr>
                            <th class="px-6 py-4">Menu</th>
                            <th class="px-6 py-4">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-bold text-slate-700"><?php echo e($menu->name); ?></td>
                                <td class="px-6 py-4 text-orange-600 font-black">Rp
                                    <?php echo e(number_format($menu->price, 0, ',', '.')); ?>

                                </td>
                                <td class="px-6 py-4">
                                    <?php if($menu->image): ?>
                                        <img src="<?php echo e(url('storage/' . $menu->image)); ?>"
                                            class="w-20 h-20 object-cover rounded-xl shadow-md border" alt="Foto">
                                    <?php else: ?>
                                        <span class="text-gray-400">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 flex gap-4">
                                    <a href="<?php echo e(route('menus.edit', $menu->id)); ?>"
                                        class="text-blue-600 font-bold hover:text-blue-800 transition">
                                        Edit
                                    </a>

                                    <form action="<?php echo e(route('menus.destroy', $menu->id)); ?>" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit"
                                            class="text-red-600 font-bold hover:text-red-800 transition">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html><?php /**PATH D:\mico otodidak\laravel\IRFAN\catering-app\resources\views/admin/menus/index.blade.php ENDPATH**/ ?>