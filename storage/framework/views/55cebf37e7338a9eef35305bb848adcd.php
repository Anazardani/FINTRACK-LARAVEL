<?php $__env->startSection('title', 'Transaksi'); ?>

<?php $__env->startSection('content'); ?>
<?php $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.'); ?>


<div x-data="txForm()" x-init="initErrors()">

    
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-xl font-bold">Daftar Transaksi</h2>
            <p class="text-sm text-mute">Catat & kelola pemasukan serta pengeluaranmu.</p>
        </div>
        <button @click="openCreate()" class="btn-primary">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
            Tambah Transaksi
        </button>
    </div>

    
    <form method="GET" class="card mb-5 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">
        <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="input" placeholder="Cari judul…">
        <select name="type" class="input">
            <option value="">Semua tipe</option>
            <option value="income"  <?php if(request('type') === 'income'): echo 'selected'; endif; ?>>Pemasukan</option>
            <option value="expense" <?php if(request('type') === 'expense'): echo 'selected'; endif; ?>>Pengeluaran</option>
        </select>
        <select name="category" class="input">
            <option value="">Semua kategori</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($c->id); ?>" <?php if(request('category') == $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <div class="flex gap-2">
            <button class="btn-primary flex-1">Filter</button>
            <a href="<?php echo e(route('transactions.index')); ?>" class="btn-ghost">Reset</a>
        </div>
    </form>

    
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-line text-left text-xs uppercase tracking-wide text-mute">
                    <tr>
                        <th class="px-5 py-3.5 font-medium">Judul</th>
                        <th class="px-5 py-3.5 font-medium">Kategori</th>
                        <th class="px-5 py-3.5 font-medium">Tanggal</th>
                        <th class="px-5 py-3.5 text-right font-medium">Jumlah</th>
                        <th class="px-5 py-3.5 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b border-line/50 transition hover:bg-surface-2/50">
                            <td class="px-5 py-3.5">
                                <p class="font-medium"><?php echo e($trx->title); ?></p>
                                <?php if($trx->note): ?>
                                    <p class="truncate text-xs text-mute" style="max-width:16rem"><?php echo e($trx->note); ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-line px-2.5 py-1 text-xs">
                                    <span class="h-2 w-2 rounded-full" style="background: <?php echo e($trx->category->color); ?>"></span>
                                    <?php echo e($trx->category->name); ?>

                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-mute"><?php echo e($trx->transaction_date->translatedFormat('d M Y')); ?></td>
                            <td class="amount px-5 py-3.5 text-right font-semibold <?php echo e($trx->category->type === 'income' ? 'text-emerald-400' : 'text-rose-400'); ?>">
                                <?php echo e($trx->category->type === 'income' ? '+' : '−'); ?><?php echo e($rp($trx->amount)); ?>

                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1.5">
                                    
                                    <button title="Edit"
                                        @click="openEdit({
                                            id: <?php echo e($trx->id); ?>,
                                            title: <?php echo \Illuminate\Support\Js::from($trx->title)->toHtml() ?>,
                                            amount: '<?php echo e($trx->amount); ?>',
                                            transaction_date: '<?php echo e($trx->transaction_date->toDateString()); ?>',
                                            category_id: <?php echo e($trx->category_id); ?>,
                                            note: <?php echo \Illuminate\Support\Js::from($trx->note)->toHtml() ?>
                                        })"
                                        class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2 hover:text-brand">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-9.5a2.1 2.1 0 113 3L12 18l-4 1 1-4z"/></svg>
                                    </button>
                                    
                                    <form method="POST" action="<?php echo e(route('transactions.destroy', $trx->id)); ?>"
                                          onsubmit="return confirm('Hapus transaksi ini?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" title="Hapus"
                                            class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2 hover:text-rose-400">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m-7 0v12a1 1 0 001 1h6a1 1 0 001-1V7"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-5 py-12 text-center text-mute">Belum ada transaksi. Klik “Tambah Transaksi”.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <?php if($transactions->hasPages()): ?>
            <div class="border-t border-line px-5 py-4"><?php echo e($transactions->links()); ?></div>
        <?php endif; ?>
    </div>

    
    <div x-show="open" x-cloak class="fixed inset-0 z-50 grid place-items-center p-4">
        
        <div @click="open = false" class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>

        <div class="card relative w-full max-w-lg p-6 shadow-2xl"
             x-transition.scale.origin.center>
            <div class="mb-5 flex items-center justify-between">
                <h3 class="font-display text-lg font-bold" x-text="mode === 'edit' ? 'Edit Transaksi' : 'Tambah Transaksi'"></h3>
                <button @click="open = false" class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2">✕</button>
            </div>

            
            <?php if($errors->any()): ?>
                <div class="mb-4 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                    <ul class="list-inside list-disc space-y-0.5">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($e); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            
            <form method="POST" :action="actionUrl" class="space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="_method" x-bind:value="mode === 'edit' ? 'PUT' : 'POST'">
                
                <input type="hidden" name="id" :value="form.id">

                <div>
                    <label class="label">Judul</label>
                    <input name="title" type="text" x-model="form.title" class="input" placeholder="mis. Belanja bulanan" required>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Jumlah (Rp)</label>
                        <input name="amount" type="number" step="0.01" min="0.01" x-model="form.amount" class="input" placeholder="0" required>
                    </div>
                    <div>
                        <label class="label">Tanggal</label>
                        <input name="transaction_date" type="date" x-model="form.transaction_date" class="input" required>
                    </div>
                </div>

                <div>
                    <label class="label">Kategori</label>
                    <select name="category_id" x-model="form.category_id" class="input" required>
                        <option value="" disabled>Pilih kategori…</option>
                        <optgroup label="Pemasukan">
                            <?php $__currentLoopData = $categories->where('type', 'income'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </optgroup>
                        <optgroup label="Pengeluaran">
                            <?php $__currentLoopData = $categories->where('type', 'expense'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label class="label">Catatan (opsional)</label>
                    <textarea name="note" x-model="form.note" rows="2" class="input" placeholder="Detail tambahan…"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="open = false" class="btn-ghost">Batal</button>
                    <button type="submit" class="btn-primary" x-text="mode === 'edit' ? 'Simpan Perubahan' : 'Simpan'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function txForm() {
        return {
            open: false,
            mode: 'create',
            today: '<?php echo e(now()->toDateString()); ?>',
            form: { id: null, title: '', amount: '', transaction_date: '', category_id: '', note: '' },

            // URL action dihitung sesuai mode.
            get actionUrl() {
                return this.mode === 'edit'
                    ? '<?php echo e(url('transactions')); ?>/' + this.form.id
                    : '<?php echo e(route('transactions.store')); ?>';
            },

            openCreate() {
                this.mode = 'create';
                this.form = { id: null, title: '', amount: '', transaction_date: this.today, category_id: '', note: '' };
                this.open = true;
            },

            openEdit(data) {
                this.mode = 'edit';
                this.form = { ...data, note: data.note ?? '' };
                this.open = true;
            },

            // Jika submit gagal (ada error), buka kembali modal dengan input sebelumnya.
            initErrors() {
                <?php if($errors->any()): ?>
                    this.mode = '<?php echo e(old('_method') === 'PUT' ? 'edit' : 'create'); ?>';
                    this.form = {
                        id: <?php echo e(old('id') ?: 'null'); ?>,
                        title: <?php echo \Illuminate\Support\Js::from(old('title'))->toHtml() ?>,
                        amount: <?php echo \Illuminate\Support\Js::from(old('amount'))->toHtml() ?>,
                        transaction_date: <?php echo \Illuminate\Support\Js::from(old('transaction_date', now()->toDateString()))->toHtml() ?>,
                        category_id: <?php echo \Illuminate\Support\Js::from(old('category_id'))->toHtml() ?>,
                        note: <?php echo \Illuminate\Support\Js::from(old('note', ''))->toHtml() ?>,
                    };
                    this.open = true;
                <?php endif; ?>
            },
        };
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\anaza\Downloads\fintrack-laravel\resources\views/transactions/index.blade.php ENDPATH**/ ?>