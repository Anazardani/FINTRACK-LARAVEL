<?php $__env->startSection('title', 'Masuk'); ?>

<?php $__env->startSection('content'); ?>
    <h2 class="font-display text-xl font-bold text-center">Selamat datang kembali</h2>
    <p class="mb-6 mt-1 text-sm text-mute text-center">Masuk untuk melanjutkan ke dashboard.</p>

    
    <?php if($errors->any()): ?>
        <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?> 

        <div>
            <label class="label" for="email">Email</label>
            <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>"
                   class="input" placeholder="nama@email.com" required autofocus>
        </div>

        <div>
            <label class="label" for="password">Password</label>
            <input id="password" name="password" type="password"
                   class="input" placeholder="••••••••" required>
        </div>

        <label class="flex items-center gap-2 text-sm text-mute">
            <input type="checkbox" name="remember"
                   class="h-4 w-4 rounded border-line bg-surface-2 text-brand focus:ring-brand/30">
            Ingat saya
        </label>

        <button type="submit" class="btn-primary w-full">Masuk</button>
    </form>

    <p class="mt-6 text-center text-sm text-mute">
        Belum punya akun?
        <a href="<?php echo e(route('register')); ?>" class="font-semibold text-brand hover:underline">Daftar sekarang</a>
    </p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\anaza\Downloads\fintrack-laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>