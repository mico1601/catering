<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Mico Catering</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 font-sans">
    <div class="max-w-2xl mx-auto py-12 px-4">
        <div class="bg-white shadow-2xl rounded-3xl p-8 border border-slate-100">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-black text-slate-900 uppercase">Edit Menu</h1>
                <a href="<?php echo e(route('menus.index')); ?>" class="text-slate-500 hover:text-slate-800 font-bold"> Kembali</a>
            </div>

            <form action="<?php echo e(route('menus.update', $menu->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?> <input type="text" name="name" value="<?php echo e($menu->name); ?>">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Menu</label>
                        <input type="text" name="name" value="<?php echo e($menu->name); ?>"
                            class="w-full border-slate-200 rounded-xl bg-slate-50 px-4 py-3 focus:ring-2 focus:ring-orange-500 outline-none"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="<?php echo e((int) $menu->price); ?>"
                            class="w-full border-slate-200 rounded-xl bg-slate-50 px-4 py-3 focus:ring-2 focus:ring-orange-500 outline-none"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi</label>
                        <textarea name="description" rows="4"
                            class="w-full border-slate-200 rounded-xl bg-slate-50 px-4 py-3 focus:ring-2 focus:ring-orange-500 outline-none"><?php echo e($menu->description); ?></textarea>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-100 uppercase tracking-widest">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</body>

</html><?php /**PATH D:\mico otodidak\laravel\IRFAN\catering-app\resources\views/admin/menus/edit.blade.php ENDPATH**/ ?>