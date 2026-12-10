<div class="w-full max-w-md">
    <div class="mb-8 flex flex-col items-center text-center">
        <img src="{{ asset('assets/img/logo-rag-holdings.webp') }}" alt="RAG Holdings" class="h-14 w-auto">
        <p class="eyebrow mt-6">GCC Kochi · Admin</p>
    </div>

    <div class="glass glass-strong rounded-[1.75rem] p-7 sm:p-9">
        <h1 class="text-[24px] font-extrabold !text-white">Sign in</h1>
        <p class="mt-1.5 text-[14px] text-white/60">Leads from the Global Capability Centre landing page.</p>

        <form wire:submit="login" class="mt-7 space-y-5" novalidate>
            <div>
                <label for="email" class="field-label">Email</label>
                <input wire:model="email" id="email" type="email" autocomplete="username" autofocus class="field" placeholder="you@ragroup.ae"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email') <p id="email-error" class="field-error">{{ $message }}</p> @enderror
            </div>
            <div x-data="{ show: false }">
                <label for="password" class="field-label">Password</label>
                <div class="relative">
                    <input wire:model="password" id="password" :type="show ? 'text' : 'password'" type="password" autocomplete="current-password" class="field pr-12"
                           @error('password') aria-invalid="true" @enderror>
                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 grid w-12 place-items-center text-white/50 hover:text-gold" :aria-label="show ? 'Hide password' : 'Show password'">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                @error('password') <p class="field-error">{{ $message }}</p> @enderror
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
    <p class="mt-6 text-center text-[13px] text-white/45"><a href="{{ route('home') }}" class="hover:text-gold">← Back to the landing page</a></p>
</div>
