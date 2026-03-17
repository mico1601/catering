<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php if(session('success')): ?>
                <div id="notif-container" class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
                    <div class="bg-orange-500 border-l-4 border-orange-700 text-white p-4 rounded shadow-md flex justify-between items-center animate-bounce-short">
                        <div class="flex items-center">
                            <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <p class="font-bold"><?php echo e(session('success')); ?></p>
                        </div>
                        <button onclick="document.getElementById('notif-container').remove()" class="text-white font-bold">&times;</button>
                    </div>
                </div>

                <script>
                    // Menghilangkan notifikasi otomatis setelah 3 detik
                    setTimeout(() => {
                        const notif = document.getElementById('notif-container');
                        if(notif) {
                            notif.style.transition = "opacity 0.5s ease";
                            notif.style.opacity = "0";
                            setTimeout(() => notif.remove(), 500);
                        }
                    }, 3000);
                </script>
            <?php endif; ?>
<!-- <div class="bg-orange-500 text-white p-4">
    
</div> -->
            <?php if(isset($header)): ?>
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <?php echo e($header); ?>

                    </div>
                </header>
            <?php endif; ?>

            <main>
                <?php echo e($slot); ?>

            </main>
        </div>
    </body>
</html><?php /**PATH D:\mico otodidak\laravel\IRFAN\catering-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>