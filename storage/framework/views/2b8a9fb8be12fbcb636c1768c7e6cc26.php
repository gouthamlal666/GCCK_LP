<div class="w-full max-w-md">
    <div class="mb-8 flex flex-col items-center text-center">
        <img src="<?php echo e(asset('assets/img/logo-rag-holdings.webp')); ?>" alt="RAG Holdings" class="h-14 w-auto">
        <p class="eyebrow mt-6">GCC Kochi · Admin</p>
    </div>

    <div class="glass glass-strong rounded-[1.75rem] p-7 sm:p-9">
        <h1 class="text-[24px] font-extrabold !text-white">Sign in</h1>
        <p class="mt-1.5 text-[14px] text-white/60">Leads from the Global Capability Centre landing page.</p>

        <form wire:submit="login" class="mt-7 space-y-5" novalidate>
            <div>
                <label for="email" class="field-label">Email</label>
                <input wire:model="email" id="email" type="email" autocomplete="username" autofocus class="field" placeholder="you@ragroup.ae"
                       <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> aria-invalid="true" aria-describedby="email-error" <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p id="email-error" class="field-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div x-data="{ show: false }">
                <label for="password" class="field-label">Password</label>
                <div class="relative">
                    <input wire:model="password" id="password" :type="show ? 'text' : 'password'" type="password" autocomplete="current-password" class="field pr-12"
                           <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> aria-invalid="true" <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>>
                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 grid w-12 place-items-center text-white/50 hover:text-gold" :aria-label="show ? 'Hide password' : 'Show password'">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="field-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <label class="flex cursor-pointer items-center gap-3 text-[14px] text-white/75">
                <input wire:model="remember" type="checkbox" class="h-5 w-5 rounded border-white/30 bg-white/10 text-gold focus:ring-gold/40">
                Keep me signed in
            </label>
            <button type="submit" class="btn-gold w-full !min-h-[52px]" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="login">Sign in</span>
                <span wire:loading wire:target="login">Signing in…</span>
            </button>
        </form>
    </div>
    <p class="mt-6 text-center text-[13px] text-white/45"><a href="<?php echo e(route('home')); ?>" class="hover:text-gold">← Back to the landing page</a></p>
</div>
<?php /**PATH /Users/gouthamlal/Desktop/global-capability-center-LP/resources/views/livewire/admin/login.blade.php ENDPATH**/ ?>