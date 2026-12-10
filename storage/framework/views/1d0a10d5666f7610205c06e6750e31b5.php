<?php
    $input = 'block w-full rounded-xl border-navy/15 bg-white text-[14px] text-navy shadow-sm focus:border-gold focus:ring-gold/30';
?>
<div class="space-y-5">
    
    <div class="flex flex-wrap gap-2">
        <?php $all = $counts->sum(); ?>
        <button type="button" wire:click="$set('status', '')" class="rounded-full px-4 py-2 text-[13px] font-bold transition <?php echo e($status === '' ? 'bg-navy text-white' : 'bg-white text-slate ring-1 ring-navy/10 hover:text-navy'); ?>">All <span class="opacity-60"><?php echo e($all); ?></span></button>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = \App\Models\Lead::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <button type="button" wire:click="$set('status', '<?php echo e($key); ?>')" class="rounded-full px-4 py-2 text-[13px] font-bold transition <?php echo e($status === $key ? 'bg-navy text-white' : 'bg-white text-slate ring-1 ring-navy/10 hover:text-navy'); ?>"><?php echo e($label); ?> <span class="opacity-60"><?php echo e($counts[$key] ?? 0); ?></span></button>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>

    
    <div class="rounded-card bg-white p-4 shadow-card ring-1 ring-navy/[.06] sm:p-5">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div class="relative lg:col-span-2">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate/50" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" wire:model.live.debounce.350ms="search" placeholder="Name, email, company or phone" class="<?php echo e($input); ?> pl-10" aria-label="Search leads">
            </div>
            <select wire:model.live="location" class="<?php echo e($input); ?>" aria-label="Form">
                <option value="">Any form</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = \App\Models\Lead::LOCATIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?><option value="<?php echo e($k); ?>"><?php echo e($v); ?></option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
            <select wire:model.live="teamSize" class="<?php echo e($input); ?>" aria-label="Team size">
                <option value="">Any team size</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = \App\Models\Lead::TEAM_SIZES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?><option value="<?php echo e($v); ?>"><?php echo e($v); ?></option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
            <input type="date" wire:model.live="from" class="<?php echo e($input); ?>" aria-label="From date">
            <input type="date" wire:model.live="to" class="<?php echo e($input); ?>" aria-label="To date">
        </div>
        <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
            <p class="text-[13px] text-slate/70">
                <?php echo e(number_format($leads->total())); ?> <?php echo e(\Illuminate\Support\Str::plural('lead', $leads->total())); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filtered): ?> · <button type="button" wire:click="clearFilters" class="font-bold text-gold-dark hover:text-navy">Clear filters</button> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
            <a href="<?php echo e($exportUrl); ?>" class="inline-flex items-center gap-2 rounded-xl bg-navy px-4 py-2.5 text-[13px] font-bold text-white transition hover:bg-navy-800">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 3v12m0 0-4-4m4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                Export CSV
            </a>
        </div>
    </div>

    
    <div class="overflow-hidden rounded-card bg-white shadow-card ring-1 ring-navy/[.06]">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-[14px]">
                <thead class="bg-light/70 text-[11px] font-bold uppercase tracking-[0.12em] text-slate/60">
                    <tr>
                        <th class="px-5 py-3.5">Lead</th>
                        <th class="px-5 py-3.5">Contact</th>
                        <th class="px-5 py-3.5">Team</th>
                        <th class="hidden px-5 py-3.5 xl:table-cell">Roles</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Received</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-navy/[.06]" wire:loading.class="opacity-50">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'lead-'.e($lead->id).''; ?>wire:key="lead-<?php echo e($lead->id); ?>" wire:click="open(<?php echo e($lead->id); ?>)" class="cursor-pointer transition hover:bg-light/60 <?php echo e($selectedId === $lead->id ? 'bg-gold/[.07]' : ''); ?>">
                            <td class="px-5 py-4">
                                <p class="font-bold text-navy"><?php echo e($lead->full_name); ?></p>
                                <p class="text-[13px] text-slate/60"><?php echo e($lead->company); ?></p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-navy"><?php echo e($lead->work_email); ?></p>
                                <p class="text-[13px] text-slate/60"><?php echo e($lead->phone); ?></p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <p class="font-semibold text-navy"><?php echo e($lead->team_size); ?></p>
                                <p class="text-[13px] text-slate/60"><?php echo e($lead->hq_country ?: '—'); ?></p>
                            </td>
                            <td class="hidden max-w-[240px] px-5 py-4 text-[13px] text-slate/80 xl:table-cell"><p class="line-clamp-2"><?php echo e($lead->roles ?: '—'); ?></p></td>
                            <td class="px-5 py-4"><?php echo $__env->make('livewire.admin.partials.status', ['status' => $lead->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <p class="text-navy"><?php echo e($lead->created_at->format('j M Y')); ?></p>
                                <p class="text-[12px] text-slate/60"><?php echo e($lead->created_at->format('H:i')); ?> · <?php echo e(\App\Models\Lead::LOCATIONS[$lead->form_location] ?? $lead->form_location); ?></p>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr><td colspan="6" class="px-5 py-16 text-center text-slate/60"><?php echo e($filtered ? 'No leads match these filters.' : 'No leads yet. They appear here as soon as someone sends the form on the landing page.'); ?></td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($leads->hasPages()): ?>
            <div class="border-t border-navy/[.06] px-5 py-4"><?php echo e($leads->links()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->selected): ?>
        <?php $l = $this->selected; ?>
        <div class="fixed inset-0 z-40 bg-navy-950/40" wire:click="close" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'backdrop-'.e($l->id).''; ?>wire:key="backdrop-<?php echo e($l->id); ?>"></div>
        <aside class="fixed inset-y-0 right-0 z-50 flex w-full max-w-lg flex-col bg-white shadow-2xl" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'panel-'.e($l->id).''; ?>wire:key="panel-<?php echo e($l->id); ?>" x-data x-init="$el.focus()" tabindex="-1" @keydown.escape.window="$wire.close()" role="dialog" aria-label="Lead details">
            <div class="flex items-start gap-4 border-b border-navy/[.07] px-6 py-5">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-navy text-[16px] font-bold text-gold"><?php echo e(mb_strtoupper(mb_substr($l->full_name, 0, 1))); ?></span>
                <div class="min-w-0 flex-1">
                    <h2 class="truncate text-[18px] font-extrabold"><?php echo e($l->full_name); ?></h2>
                    <p class="truncate text-[14px] text-slate/70"><?php echo e($l->company); ?></p>
                    <p class="mt-1 text-[12px] text-slate/50">Received <?php echo e($l->created_at->format('j M Y, H:i')); ?> · <?php echo e($l->created_at->diffForHumans()); ?></p>
                </div>
                <button type="button" wire:click="close" class="grid h-9 w-9 place-items-center rounded-lg text-slate/60 hover:bg-light hover:text-navy" aria-label="Close">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="flex-1 space-y-6 overflow-y-auto px-6 py-6">
                <div class="grid grid-cols-3 gap-2">
                    <a href="mailto:<?php echo e($l->work_email); ?>" class="flex flex-col items-center gap-1 rounded-xl bg-light px-3 py-3 text-[12px] font-bold text-navy hover:bg-gold/15">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>Email</a>
                    <a href="tel:<?php echo e(preg_replace('/[^\d+]/', '', $l->phone)); ?>" class="flex flex-col items-center gap-1 rounded-xl bg-light px-3 py-3 text-[12px] font-bold text-navy hover:bg-gold/15">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2Z"/></svg>Call</a>
                    <a href="https://wa.me/<?php echo e(preg_replace('/\D/', '', $l->phone)); ?>" target="_blank" rel="noopener" class="flex flex-col items-center gap-1 rounded-xl bg-light px-3 py-3 text-[12px] font-bold text-navy hover:bg-gold/15">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M3 21l1.7-5A8.5 8.5 0 1 1 8 19.4L3 21Z"/></svg>WhatsApp</a>
                </div>

                <dl class="grid grid-cols-2 gap-x-4 gap-y-4 text-[14px]">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                        'Email' => $l->work_email, 'Phone' => $l->phone,
                        'Team size' => $l->team_size, 'Head office' => $l->hq_country ?: '—',
                        'Roles to move' => $l->roles ?: '—', 'Form' => \App\Models\Lead::LOCATIONS[$l->form_location] ?? $l->form_location,
                        'Source' => $l->sourceLabel(), 'Campaign' => $l->utm_campaign ?: '—',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="<?php echo e(in_array($k, ['Email', 'Roles to move']) ? 'col-span-2' : ''); ?>">
                            <dt class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate/50"><?php echo e($k); ?></dt>
                            <dd class="mt-1 break-words font-semibold text-navy"><?php echo e($v); ?></dd>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </dl>

                <form wire:submit="save" class="space-y-4 rounded-card bg-light p-5">
                    <div>
                        <label for="edit-status" class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate/60">Status</label>
                        <select id="edit-status" wire:model="editStatus" class="<?php echo e($input); ?> mt-1.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = \App\Models\Lead::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?><option value="<?php echo e($k); ?>"><?php echo e($v); ?></option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label for="edit-notes" class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate/60">Notes</label>
                        <textarea id="edit-notes" wire:model="editNotes" rows="4" class="<?php echo e($input); ?> mt-1.5" placeholder="Call notes, next steps…"></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['editNotes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[13px] text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <button type="submit" class="btn-gold w-full" wire:loading.attr="disabled" wire:target="save">Save changes</button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($l->contacted_at): ?>
                        <p class="text-center text-[12px] text-slate/60">First followed up <?php echo e($l->contacted_at->format('j M Y, H:i')); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </form>

                <details class="group rounded-card ring-1 ring-navy/[.08]">
                    <summary class="cursor-pointer list-none px-5 py-3.5 text-[13px] font-bold text-navy">Tracking details <span class="float-right text-slate/50 transition group-open:rotate-180">⌄</span></summary>
                    <dl class="space-y-3 border-t border-navy/[.06] px-5 py-4 text-[13px]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                            'UTM source' => $l->utm_source, 'UTM medium' => $l->utm_medium, 'UTM campaign' => $l->utm_campaign,
                            'UTM content' => $l->utm_content, 'UTM term' => $l->utm_term, 'Google click ID' => $l->gclid,
                            'Meta click ID' => $l->fbclid, 'LinkedIn ID' => $l->li_fat_id, 'First landing page' => $l->landing_url,
                            'Sent from page' => $l->page_url, 'IP address' => $l->ip_address, 'Browser' => $l->user_agent,
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div><dt class="text-slate/50"><?php echo e($k); ?></dt><dd class="break-all text-navy"><?php echo e($v ?: '—'); ?></dd></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </dl>
                </details>

                <div x-data="{ confirm: false }" class="pb-2">
                    <button type="button" x-show="!confirm" @click="confirm = true" class="text-[13px] font-bold text-rose-600 hover:text-rose-700">Delete this lead</button>
                    <div x-show="confirm" x-cloak class="rounded-xl bg-rose-50 p-4 text-[13px] text-rose-700">
                        <p class="font-semibold">Delete <?php echo e($l->full_name); ?> for good? This can't be undone.</p>
                        <div class="mt-3 flex gap-2">
                            <button type="button" wire:click="delete" class="rounded-lg bg-rose-600 px-3 py-2 font-bold text-white hover:bg-rose-700">Yes, delete</button>
                            <button type="button" @click="confirm = false" class="rounded-lg px-3 py-2 font-bold text-rose-700 hover:bg-rose-100">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH /Users/gouthamlal/Desktop/global-capability-center-LP/resources/views/livewire/admin/leads.blade.php ENDPATH**/ ?>