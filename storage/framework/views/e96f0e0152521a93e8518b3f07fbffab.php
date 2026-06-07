<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Masuk'); ?> · Finlytics</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@600;700;800&display=swap"
        rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body class="grid min-h-screen place-items-center p-4">

    <div class="w-full max-w-md">
        
        <div class="mb-8 flex items-center justify-center gap-2.5">
            <div
                class="grid h-10 w-10 place-items-center rounded-xl bg-brand text-base font-display text-xl font-extrabold">
                F
            </div>
            <span class="font-display text-2xl font-bold tracking-tight">Finlytics</span>
        </div>

        <div class="card p-7 shadow-2xl">
            <?php echo $__env->yieldContent('content'); ?>
        </div>

        <p class="mt-6 text-center text-xs text-mute">
            Kelola keuangan pribadimu dengan rapi & aman.
        </p>
        <p class="mt-1 text-center text-xs text-mute">
            Designed & Developed by <span class="font-medium text-primary text-brand">Ana Zardani</span>
        </p>
    </div>

</body>

</html>
<?php /**PATH C:\Users\anaza\Downloads\fintrack-laravel\resources\views/layouts/guest.blade.php ENDPATH**/ ?>