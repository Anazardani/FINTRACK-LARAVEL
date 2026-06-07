<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<?php
    // Helper kecil untuk format Rupiah agar view tetap ringkas.
    $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
?>


<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

    
    <div class="card relative overflow-hidden p-5">
        
        <div class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full bg-brand/20 blur-2xl"></div>
        <p class="text-sm text-mute">Saldo Total</p>
        <p class="amount mt-2 text-3xl font-bold <?php echo e($balance >= 0 ? 'text-zinc-50' : 'text-rose-400'); ?>">
            <?php echo e($rp($balance)); ?>

        </p>
        <p class="mt-1 text-xs text-mute">Akumulasi seluruh pemasukan − pengeluaran</p>
    </div>

    
    <div class="card p-5">
        <div class="flex items-center gap-2 text-sm text-mute">
            <span class="grid h-7 w-7 place-items-center rounded-lg bg-emerald-500/15 text-emerald-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
            </span>
            Pemasukan Bulan Ini
        </div>
        <p class="amount mt-2 text-2xl font-bold text-emerald-400"><?php echo e($rp($monthIncome)); ?></p>
    </div>

    
    <div class="card p-5">
        <div class="flex items-center gap-2 text-sm text-mute">
            <span class="grid h-7 w-7 place-items-center rounded-lg bg-rose-500/15 text-rose-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </span>
            Pengeluaran Bulan Ini
        </div>
        <p class="amount mt-2 text-2xl font-bold text-rose-400"><?php echo e($rp($monthExpense)); ?></p>
    </div>
</div>


<div class="mt-6 grid gap-4 lg:grid-cols-3">

    
    <div class="card p-5 lg:col-span-2">
        <h3 class="font-display font-semibold">Arus Kas 6 Bulan Terakhir</h3>
        <p class="mb-4 text-xs text-mute">Perbandingan pemasukan vs pengeluaran</p>
        <div class="h-72"><canvas id="cashflowChart"></canvas></div>
    </div>

    
    <div class="card p-5">
        <h3 class="font-display font-semibold">Pengeluaran per Kategori</h3>
        <p class="mb-4 text-xs text-mute">Bulan ini</p>
        <?php if($expenseByCategory->isEmpty()): ?>
            <div class="grid h-64 place-items-center text-sm text-mute">Belum ada pengeluaran bulan ini.</div>
        <?php else: ?>
            <div class="h-64"><canvas id="categoryChart"></canvas></div>
        <?php endif; ?>
    </div>
</div>


<div class="card mt-6 overflow-hidden">
    <div class="flex items-center justify-between border-b border-line p-5">
        <h3 class="font-display font-semibold">Transaksi Terbaru</h3>
        <a href="<?php echo e(route('transactions.index')); ?>" class="text-sm font-medium text-brand hover:underline">Lihat semua →</a>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-center gap-4 border-b border-line/60 px-5 py-3.5 last:border-0">
            <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: <?php echo e($trx->category->color); ?>"></span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-medium"><?php echo e($trx->title); ?></p>
                <p class="text-xs text-mute"><?php echo e($trx->category->name); ?> · <?php echo e($trx->transaction_date->translatedFormat('d M Y')); ?></p>
            </div>
            <span class="amount text-sm font-semibold <?php echo e($trx->category->type === 'income' ? 'text-emerald-400' : 'text-rose-400'); ?>">
                <?php echo e($trx->category->type === 'income' ? '+' : '−'); ?><?php echo e($rp($trx->amount)); ?>

            </span>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="grid place-items-center py-12 text-sm text-mute">Belum ada transaksi.</div>
    <?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Data dari controller, sudah di-encode otomatis & aman (escaping ditangani Blade).
    const labels  = <?php echo json_encode($monthlyLabels, 15, 512) ?>;
    const income  = <?php echo json_encode($monthlyIncome, 15, 512) ?>;
    const expense = <?php echo json_encode($monthlyExpense, 15, 512) ?>;

    // Default warna teks chart agar cocok dengan tema gelap.
    Chart.defaults.color = '#8A93A2';
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    const grid = { color: 'rgba(255,255,255,.05)' };

    // 1) Chart batang arus kas
    new Chart(document.getElementById('cashflowChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Pemasukan',   data: income,  backgroundColor: '#34D399', borderRadius: 6, maxBarThickness: 22 },
                { label: 'Pengeluaran', data: expense, backgroundColor: '#FB7185', borderRadius: 6, maxBarThickness: 22 },
            ],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { labels: { usePointStyle: true, boxWidth: 8 } } },
            scales: {
                x: { grid: { display: false } },
                y: { grid, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } },
            },
        },
    });

    // 2) Chart donat komposisi pengeluaran (hanya bila ada data)
    <?php if($expenseByCategory->isNotEmpty()): ?>
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($expenseByCategory->pluck('name'), 15, 512) ?>,
            datasets: [{
                data: <?php echo json_encode($expenseByCategory->pluck('total'), 15, 512) ?>,
                backgroundColor: <?php echo json_encode($expenseByCategory->pluck('color'), 15, 512) ?>,
                borderColor: '#12151B', borderWidth: 3,
            }],
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '62%',
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14 } } },
        },
    });
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\anaza\Downloads\fintrack-laravel\resources\views/dashboard.blade.php ENDPATH**/ ?>