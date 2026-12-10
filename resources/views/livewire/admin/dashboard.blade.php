@php
    $max = max(1, $chart->max('count'));
    $tiles = [
        ['label' => 'All leads', 'value' => $stats['total'], 'note' => 'Since launch'],
        ['label' => 'Last '.$range.' days', 'value' => $stats['in_range'], 'note' => $stats['change'] === null ? 'No earlier data' : (($stats['change'] >= 0 ? '+' : '').$stats['change'].'% vs previous '.$range.' days'), 'up' => $stats['change'] === null ? null : $stats['change'] >= 0],
        ['label' => 'Today', 'value' => $stats['today'], 'note' => now()->format('j M Y')],
        ['label' => 'Waiting for a reply', 'value' => $stats['new'], 'note' => 'Status: New', 'gold' => true],
    ];
@endphp
<div class="space-y-6">
    {{-- Stat tiles --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($tiles as $t)
            <div class="rounded-card p-5 shadow-card ring-1 ring-navy/[.06] {{ ($t['gold'] ?? false) ? 'bg-navy text-white' : 'bg-white' }}">
                <p class="text-[12px] font-bold uppercase tracking-[0.14em] {{ ($t['gold'] ?? false) ? 'text-gold' : 'text-slate/60' }}">{{ $t['label'] }}</p>
                <p class="mt-3 text-[34px] font-extrabold leading-none {{ ($t['gold'] ?? false) ? 'text-white' : 'text-navy' }}">{{ number_format($t['value']) }}</p>
                <p class="mt-2 text-[13px] {{ isset($t['up']) && $t['up'] !== null ? ($t['up'] ? 'text-emerald-600' : 'text-rose-600') : (($t['gold'] ?? false) ? 'text-white/60' : 'text-slate/60') }}">{{ $t['note'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Chart --}}
    <div class="rounded-card bg-white p-5 shadow-card ring-1 ring-navy/[.06] sm:p-7">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-[16px] font-extrabold">Leads per day</h2>
                <p class="text-[13px] text-slate/60">{{ $chart->first()['date']->format('j M') }} to {{ $chart->last()['date']->format('j M Y') }}</p>
            </div>
            <div class="inline-flex rounded-xl bg-light p-1">
                @foreach ([7, 30, 90] as $d)
                    <button type="button" wire:click="setRange({{ $d }})" class="rounded-lg px-3 py-1.5 text-[13px] font-bold transition {{ $range === $d ? 'bg-white text-navy shadow-sm' : 'text-slate/60 hover:text-navy' }}">{{ $d }} days</button>
                @endforeach
            </div>
        </div>
        <div class="mt-6 flex h-48 items-end gap-[3px]" wire:loading.class="opacity-50">
            @foreach ($chart as $day)
                <div class="group relative flex h-full flex-1 items-end">
                    <div class="w-full rounded-t-[3px] {{ $day['count'] ? 'bg-gradient-to-t from-gold-dark to-gold-light' : 'bg-light' }}" style="height: {{ $day['count'] ? max(4, $day['count'] / $max * 100) : 3 }}%"></div>
                    <div class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-2 hidden -translate-x-1/2 whitespace-nowrap rounded-lg bg-navy px-2.5 py-1.5 text-[12px] font-semibold text-white group-hover:block">
                        {{ $day['date']->format('D j M') }}: {{ $day['count'] }} {{ \Illuminate\Support\Str::plural('lead', $day['count']) }}
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-2 flex justify-between text-[12px] text-slate/50">
            <span>{{ $chart->first()['date']->format('j M') }}</span><span>{{ $chart->last()['date']->format('j M') }}</span>
        </div>
    </div>

    {{-- Breakdowns --}}
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach (['Status' => $byStatus, 'Form used' => $byLocation, 'Team size' => $byTeam, 'Head office' => $byCountry] as $heading => $rows)
            @php $sum = max(1, $rows->sum()); @endphp
            <div class="rounded-card bg-white p-5 shadow-card ring-1 ring-navy/[.06]">
                <h2 class="text-[14px] font-extrabold">{{ $heading }}</h2>
                <ul class="mt-4 space-y-3">
                    @forelse ($rows->take(6) as $label => $count)
                        <li>
                            <div class="flex justify-between text-[13px]"><span class="font-semibold text-navy">{{ $label }}</span><span class="text-slate/60">{{ $count }}</span></div>
                            <div class="mt-1.5 h-1.5 rounded-full bg-light"><div class="h-full rounded-full bg-gold" style="width: {{ round($count / $sum * 100) }}%"></div></div>
                        </li>
                    @empty
                        <li class="text-[13px] text-slate/60">No leads yet.</li>
                    @endforelse
                </ul>
            </div>
        @endforeach
    </div>

    {{-- Recent --}}
    <div class="rounded-card bg-white shadow-card ring-1 ring-navy/[.06]">
        <div class="flex items-center justify-between px-5 py-4 sm:px-7">
            <h2 class="text-[16px] font-extrabold">Latest leads</h2>
            <a href="{{ route('admin.leads') }}" wire:navigate class="text-[13px] font-bold text-gold-dark hover:text-navy">See all →</a>
        </div>
        <div class="divide-y divide-navy/[.06] border-t border-navy/[.06]">
            @forelse ($recent as $lead)
                <a href="{{ route('admin.leads', ['lead' => $lead->id]) }}" wire:navigate class="flex items-center gap-4 px-5 py-3.5 transition hover:bg-light/60 sm:px-7">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-navy text-[13px] font-bold text-gold">{{ mb_strtoupper(mb_substr($lead->full_name, 0, 1)) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[14px] font-bold text-navy">{{ $lead->full_name }} <span class="font-medium text-slate/60">· {{ $lead->company }}</span></p>
                        <p class="truncate text-[13px] text-slate/60">{{ $lead->team_size }} people · {{ $lead->hq_country ?: 'Head office not given' }}</p>
                    </div>
                    <div class="hidden sm:block">@include('livewire.admin.partials.status', ['status' => $lead->status])</div>
                    <span class="w-24 shrink-0 text-right text-[12px] text-slate/60">{{ $lead->created_at->diffForHumans() }}</span>
                </a>
            @empty
                <p class="px-7 py-10 text-center text-[14px] text-slate/60">No leads yet. They appear here as soon as someone sends the form on the landing page.</p>
            @endforelse
        </div>
    </div>
</div>
