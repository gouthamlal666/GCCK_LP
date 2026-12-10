<?php
    $styles = [
        'new' => 'bg-gold/15 text-gold-dark ring-gold/30',
        'contacted' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'qualified' => 'bg-violet-50 text-violet-700 ring-violet-200',
        'won' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'lost' => 'bg-slate-100 text-slate-500 ring-slate-200',
    ];
?>
<span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[12px] font-bold ring-1 ring-inset <?php echo e($styles[$status] ?? $styles['lost']); ?>">
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span><?php echo e(\App\Models\Lead::STATUSES[$status] ?? ucfirst($status)); ?>

</span>
<?php /**PATH /Users/gouthamlal/Desktop/global-capability-center-LP/resources/views/livewire/admin/partials/status.blade.php ENDPATH**/ ?>