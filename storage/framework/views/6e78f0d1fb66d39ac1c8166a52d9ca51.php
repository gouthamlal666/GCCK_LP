<?php
    $nav = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 13h8V3H3v10Zm0 8h8v-6H3v6Zm10 0h8V11h-8v10Zm0-18v6h8V3h-8Z'],
        ['route' => 'admin.leads', 'label' => 'Leads', 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm13 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'],
        ['route' => 'admin.account', 'label' => 'Account', 'icon' => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm7.4-3a7.4 7.4 0 0 0-.1-1.2l2-1.6-2-3.4-2.4 1a7.6 7.6 0 0 0-2-1.2L14.5 3h-4l-.4 2.6a7.6 7.6 0 0 0-2 1.2l-2.4-1-2 3.4 2 1.6a7.4 7.4 0 0 0 0 2.4l-2 1.6 2 3.4 2.4-1a7.6 7.6 0 0 0 2 1.2l.4 2.6h4l.4-2.6a7.6 7.6 0 0 0 2-1.2l2.4 1 2-3.4-2-1.6c.1-.4.1-.8.1-1.2Z'],
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('layouts.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="bg-light !text-[15px]" x-data="{ nav: false }">
    
    <aside class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-navy text-white transition duration-300 lg:translate-x-0"
           :class="nav && '!translate-x-0'">
        <div class="flex h-16 items-center gap-3 border-b border-white/10 px-6">
            <img src="<?php echo e(asset('assets/img/logo-rag-holdings.webp')); ?>" alt="RAG Holdings" class="h-8 w-auto">
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-gold">GCC Admin</span>
        </div>
        <nav class="flex-1 space-y-1 px-3 py-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php $active = request()->routeIs($item['route']); ?>
                <a href="<?php echo e(route($item['route'])); ?>" wire:navigate
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[14px] font-semibold transition <?php echo e($active ? 'bg-white/10 text-gold' : 'text-white/70 hover:bg-white/5 hover:text-white'); ?>">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="<?php echo e($item['icon']); ?>"/></svg>
                    <?php echo e($item['label']); ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item['route'] === 'admin.leads'): ?>
                        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('admin.new-leads-badge', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3915923309-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </nav>
        <div class="border-t border-white/10 p-4">
            <a href="<?php echo e(route('home')); ?>" target="_blank" class="flex items-center gap-2 rounded-lg px-3 py-2 text-[13px] text-white/60 transition hover:text-gold">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M14 3h7v7M21 3l-9 9M19 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5"/></svg>
                View landing page
            </a>
            <div class="mt-3 flex items-center gap-3 rounded-xl bg-white/5 p-3">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gold text-[13px] font-bold text-navy"><?php echo e(\Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('')); ?></span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[13px] font-semibold"><?php echo e(auth()->user()->name); ?></p>
                    <p class="truncate text-[12px] text-white/50"><?php echo e(auth()->user()->email); ?></p>
                </div>
                <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg text-white/60 transition hover:bg-white/10 hover:text-gold" title="Sign out" aria-label="Sign out">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>
    <div x-show="nav" x-cloak x-transition.opacity class="fixed inset-0 z-30 bg-navy-950/60 lg:hidden" @click="nav = false"></div>

    
    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-navy/[.07] bg-white/80 px-5 backdrop-blur-md sm:px-8">
            <button type="button" class="grid h-10 w-10 place-items-center rounded-lg text-navy hover:bg-light lg:hidden" @click="nav = true" aria-label="Open menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-[18px] font-extrabold text-navy"><?php echo e($title ?? 'Admin'); ?></h1>
            <p class="ml-auto hidden text-[13px] text-slate/70 sm:block"><?php echo e(now()->format('l, j F Y')); ?></p>
        </header>
        <main class="px-5 py-8 sm:px-8 lg:py-10">
            <?php echo e($slot); ?>

        </main>
    </div>

    
    <div x-data="{ items: [] }"
         @toast.window="const id = Date.now(); items.push({ id, message: $event.detail.message }); setTimeout(() => items = items.filter(i => i.id !== id), 2600)"
         class="pointer-events-none fixed bottom-6 right-6 z-50 space-y-2">
        <template x-for="item in items" :key="item.id">
            <div x-transition class="flex items-center gap-2 rounded-xl bg-navy px-4 py-3 text-[14px] font-semibold text-white shadow-card">
                <svg class="h-4 w-4 text-gold" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                <span x-text="item.message"></span>
            </div>
        </template>
    </div>
</body>
</html>
<?php /**PATH /Users/gouthamlal/Desktop/global-capability-center-LP/resources/views/layouts/admin.blade.php ENDPATH**/ ?>