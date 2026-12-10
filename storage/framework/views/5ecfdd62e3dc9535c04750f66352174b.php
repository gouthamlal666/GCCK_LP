<?php
    $max = max(1, $chart->max('count'));
    $tiles = [
        ['label' => 'All leads', 'value' => $stats['total'], 'note' => 'Since launch'],
        ['label' => 'Last '.$range.' days', 'value' => $stats['in_range'], 'note' => $stats['change'] === null ? 'No earlier data' : (($stats['change'] >= 0 ? '+' : '').$stats['change'].'% vs previous '.$range.' days'), 'up' => $stats['change'] === null ? null : $stats['change'] >= 0],
        ['label' => 'Today', 'value' => $stats['today'], 'note' => now()->format('j M Y')],
        ['label' => 'Waiting for a reply', 'value' => $stats['new'], 'note' => 'Status: New', 'gold' => true],
    ];
?>
<div class="space-y-6">
    
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="rounded-card p-5 shadow-card ring-1 ring-navy/[.06] <?php echo e(($t['gold'] ?? false) ? 'bg-navy text-white' : 'bg-white'); ?>">
                <p class="text-[12px] font-bold uppercase tracking-[0.14em] <?php echo e(($t['gold'] ?? false) ? 'text-gold' : 'text-slate/60'); ?>"><?php echo e($t['label']); ?></p>
                <p class="mt-3 text-[34px] font-extrabold leading-none <?php echo e(($t['gold'] ?? false) ? 'text-white' : 'text-navy'); ?>"><?php echo e(number_format($t['value'])); ?></p>
                <p class="mt-2 text-[13px] <?php echo e(isset($t['up']) && $t['up'] !== null ? ($t['up'] ? 'text-emerald-600' : 'text-rose-600') : (($t['gold'] ?? false) ? 'text-white/60' : 'text-slate/60')); ?>"><?php echo e($t['note']); ?></p>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>

    
    <div class="rounded-card bg-white p-5 shadow-card ring-1 ring-navy/[.06] sm:p-7">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-[16px] font-extrabold">Leads per day</h2>
                <p class="text-[13px] text-slate/60"><?php echo e($chart->first()['date']->format('j M')); ?> to <?php echo e($chart->last()['date']->format('j M Y')); ?></p>
            </div>
            <div class="inline-flex rounded-xl bg-light p-1">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [7, 30, 90]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <button type="button" wire:click="setRange(<?php echo e($d); ?>)" class="rounded-lg px-3 py-1.5 text-[13px] font-bold transition <?php echo e($range === $d ? 'bg-white text-navy shadow-sm' : 'text-slate/60 hover:text-navy'); ?>"><?php echo e($d); ?> days</button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
        <div class="mt-6 flex h-48 items-end gap-[3px]" wire:loading.class="opacity-50">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $chart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="group relative flex h-full flex-1 items-end">
                    <div class="w-full rounded-t-[3px] <?php echo e($day['count'] ? 'bg-gradient-to-t from-gold-dark to-gold-light' : 'bg-light'); ?>" style="height: <?php echo e($day['count'] ? max(4, $day['count'] / $max * 100) : 3); ?>%"></div>
                    <div class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-2 hidden -translate-x-1/2 whitespace-nowrap rounded-lg bg-navy px-2.5 py-1.5 text-[12px] font-semibold text-white group-hover:block">
                        <?php echo e($day['date']->format('D j M')); ?>: <?php echo e($day['count']); ?> <?php echo e(\Illuminate\Support\Str::plural('lead', $day['count'])); ?>

                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
        <div class="mt-2 flex justify-between text-[12px] text-slate/50">
            <span><?php echo e($chart->first()['date']->format('j M')); ?></span><span><?php echo e($chart->last()['date']->format('j M')); ?></span>
        </div>
    </div>

    
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Status' => $byStatus, 'Form used' => $byLocation, 'Team size' => $byTeam, 'Head office' => $byCountry]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $heading => $rows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php $sum = max(1, $rows->sum()); ?>
            <div class="rounded-card bg-white p-5 shadow-card ring-1 ring-navy/[.06]">
                <h2 class="text-[14px] font-extrabold"><?php echo e($heading); ?></h2>
                <ul class="mt-4 space-y-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $rows->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li>
                            <div class="flex justify-between text-[13px]"><span class="font-semibold text-navy"><?php echo e($label); ?></span><span class="text-slate/60"><?php echo e($count); ?></span></div>
                            <div class="mt-1.5 h-1.5 rounded-full bg-light"><div class="h-full rounded-full bg-gold" style="width: <?php echo e(round($count / $sum * 100)); ?>%"></div></div>
                        </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <li class="text-[13px] text-slate/60">No leads yet.</li>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </ul>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>

    
    <div class="rounded-card bg-white shadow-card ring-1 ring-navy/[.06]">
        <div class="flex items-center justify-between px-5 py-4 sm:px-7">
            <h2 class="text-[16px] font-extrabold">Latest leads</h2>
            <a href="<?php echo e(route('admin.leads')); ?>" wire:navigate class="text-[13px] font-bold text-gold-dark hover:text-navy">See all →</a>
        </div>
        <div class="divide-y divide-navy/[.06] border-t border-navy/[.06]">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route('admin.leads', ['lead' => $lead->id])); ?>" wire:navigate class="flex items-center gap-4 px-5 py-3.5 transition hover:bg-light/60 sm:px-7">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-navy text-[13px] font-bold text-gold"><?php echo e(mb_strtoupper(mb_substr($lead->full_name, 0, 1))); ?></span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[14px] font-bold text-navy"><?php echo e($lead->full_name); ?> <span class="font-medium text-slate/60">· <?php echo e($lead->company); ?></span></p>
                        <p class="truncate text-[13px] text-slate/60"><?php echo e($lead->team_size); ?> people · <?php echo e($lead->hq_country ?: 'Head office not given'); ?></p>
                    </div>
                    <div class="hidden sm:block"><?php echo $__env->make('livewire.admin.partials.status', ['status' => $lead->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                    <span class="w-24 shrink-0 text-right text-[12px] text-slate/60"><?php echo e($lead->created_at->diffForHumans()); ?></span>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p class="px-7 py-10 text-center text-[14px] text-slate/60">No leads yet. They appear here as soon as someone sends the form on the landing page.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH /Users/gouthamlal/Desktop/global-capability-center-LP/resources/views/livewire/admin/dashboard.blade.php ENDPATH**/ ?>