<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-4 text-orange-600">Konfirmasi Pesanan</h2>
                
                <form action="<?php echo e(route('checkout.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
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
                            <?php $total = 0 ?>
                            <?php $__currentLoopData = session('cart'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $details): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $total += $details['price'] * $details['quantity'] ?>
                                <div class="flex justify-between text-sm mb-2">
                                    <span><?php echo e($details['name']); ?> (x<?php echo e($details['quantity']); ?>)</span>
                                    <span>Rp <?php echo e(number_format($details['price'] * $details['quantity'], 0, ',', '.')); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <hr class="my-2">
                            <div class="flex justify-between font-bold text-lg text-orange-600">
                                <span>Total Bayar</span>
                                <span>Rp <?php echo e(number_format($total, 0, ',', '.')); ?></span>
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
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH D:\mico otodidak\laravel\IRFAN\catering-app\resources\views/cart/checkout.blade.php ENDPATH**/ ?>