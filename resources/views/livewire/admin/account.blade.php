@php
    $input = 'block w-full rounded-xl border-navy/15 bg-white text-[14px] text-navy shadow-sm focus:border-gold focus:ring-gold/30';
    $label = 'text-[11px] font-bold uppercase tracking-[0.12em] text-slate/60';
@endphp
<div class="grid max-w-4xl gap-6 lg:grid-cols-2">
    <form wire:submit="saveName" class="space-y-5 rounded-card bg-white p-6 shadow-card ring-1 ring-navy/[.06] sm:p-7">
        <div>
            <h2 class="text-[16px] font-extrabold">Profile</h2>
            <p class="mt-1 text-[13px] text-slate/60">Signed in as {{ auth()->user()->email }}</p>
        </div>
        <div>
            <label for="name" class="{{ $label }}">Name</label>
            <input id="name" wire:model="name" type="text" class="{{ $input }} mt-1.5">
            @error('name') <p class="mt-1 text-[13px] text-rose-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn-gold">Save name</button>
    </form>

    <form wire:submit="savePassword" class="space-y-5 rounded-card bg-white p-6 shadow-card ring-1 ring-navy/[.06] sm:p-7">
        <div>
            <h2 class="text-[16px] font-extrabold">Change password</h2>
            <p class="mt-1 text-[13px] text-slate/60">At least 10 characters.</p>
        </div>
        @foreach (['current_password' => 'Current password', 'password' => 'New password', 'password_confirmation' => 'Repeat new password'] as $field => $text)
            <div>
                <label for="{{ $field }}" class="{{ $label }}">{{ $text }}</label>
                <input id="{{ $field }}" wire:model="{{ $field }}" type="password" autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}" class="{{ $input }} mt-1.5">
                @error($field) <p class="mt-1 text-[13px] text-rose-600">{{ $message }}</p> @enderror
            </div>
        @endforeach
        <button type="submit" class="btn-gold">Change password</button>
    </form>
</div>
