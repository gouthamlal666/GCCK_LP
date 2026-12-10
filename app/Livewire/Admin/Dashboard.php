<?php

namespace App\Livewire\Admin;

use App\Models\Lead;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    /** Days shown in the chart: 7, 30 or 90. */
    public int $range = 30;

    public function setRange(int $days): void
    {
        $this->range = in_array($days, [7, 30, 90], true) ? $days : 30;
    }

    public function render()
    {
        $now = now();
        $since = $now->copy()->startOfDay()->subDays($this->range - 1);
        $prevSince = $since->copy()->subDays($this->range);

        $inRange = Lead::where('created_at', '>=', $since)->count();
        $prevRange = Lead::whereBetween('created_at', [$prevSince, $since])->count();

        $stats = [
            'total' => Lead::count(),
            'in_range' => $inRange,
            'change' => $prevRange > 0 ? round(($inRange - $prevRange) / $prevRange * 100) : null,
            'today' => Lead::where('created_at', '>=', $now->copy()->startOfDay())->count(),
            'new' => Lead::where('status', 'new')->count(),
            'won' => Lead::where('status', 'won')->count(),
        ];

        return view('livewire.admin.dashboard', [
            'stats' => $stats,
            'chart' => $this->dailyCounts($since, $this->range),
            'byLocation' => $this->breakdown('form_location', Lead::LOCATIONS),
            'byTeam' => $this->breakdown('team_size'),
            'byCountry' => $this->breakdown('hq_country'),
            'byStatus' => $this->breakdown('status', Lead::STATUSES),
            'recent' => Lead::latest()->limit(6)->get(),
        ]);
    }

    /** One entry per day: ['date' => Carbon, 'count' => int]. */
    private function dailyCounts(Carbon $since, int $days): Collection
    {
        $counts = Lead::where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');

        return collect(range(0, $days - 1))->map(function ($i) use ($since, $counts) {
            $date = $since->copy()->addDays($i);

            return ['date' => $date, 'count' => (int) ($counts[$date->toDateString()] ?? 0)];
        });
    }

    /** Count of leads per value of one column, largest first, as label => count. */
    private function breakdown(string $column, array $labels = []): Collection
    {
        return Lead::selectRaw("COALESCE({$column}, '') as v, COUNT(*) as c")
            ->groupBy('v')
            ->orderByDesc('c')
            ->pluck('c', 'v')
            ->mapWithKeys(fn ($c, $v) => [($labels[$v] ?? ($v === '' ? 'Not given' : $v)) => (int) $c]);
    }
}
