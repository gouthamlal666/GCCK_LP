<?php

namespace App\Livewire\Admin;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Leads')]
class Leads extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: '')]
    public string $location = '';

    #[Url(as: 'team', except: '')]
    public string $teamSize = '';

    #[Url(except: '')]
    public string $from = '';

    #[Url(except: '')]
    public string $to = '';

    /** Lead open in the side panel. */
    #[Url(as: 'lead', except: null)]
    public ?int $selectedId = null;

    public string $editStatus = 'new';

    public string $editNotes = '';

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'status', 'location', 'teamSize', 'from', 'to'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset('search', 'status', 'location', 'teamSize', 'from', 'to');
        $this->resetPage();
    }

    public function open(int $id): void
    {
        $lead = Lead::findOrFail($id);
        $this->selectedId = $lead->id;
        $this->editStatus = $lead->status;
        $this->editNotes = (string) $lead->notes;
        unset($this->selected);
    }

    public function close(): void
    {
        $this->selectedId = null;
        unset($this->selected);
    }

    public function save(): void
    {
        $this->validate([
            'editStatus' => ['required', Rule::in(array_keys(Lead::STATUSES))],
            'editNotes' => ['nullable', 'string', 'max:5000'],
        ]);

        $lead = Lead::findOrFail($this->selectedId);
        $lead->status = $this->editStatus;
        $lead->notes = $this->editNotes ?: null;
        if ($lead->status !== 'new' && ! $lead->contacted_at) {
            $lead->contacted_at = now();
        }
        $lead->save();
        unset($this->selected);

        $this->dispatch('toast', message: 'Lead saved');
        $this->dispatch('leads-changed');
    }

    public function delete(): void
    {
        Lead::whereKey($this->selectedId)->delete();
        $this->close();
        $this->dispatch('toast', message: 'Lead deleted');
        $this->dispatch('leads-changed');
    }

    #[Computed]
    public function selected(): ?Lead
    {
        return $this->selectedId ? Lead::find($this->selectedId) : null;
    }

    public function mount(): void
    {
        if ($this->selectedId) {
            $lead = Lead::find($this->selectedId);
            $lead ? $this->open($lead->id) : $this->selectedId = null;
        }
    }

    /** Shared by this page and the CSV export. */
    public static function filteredQuery(?string $search = null, ?string $status = null, ?string $location = null, ?string $teamSize = null, ?string $from = null, ?string $to = null): Builder
    {
        return Lead::query()
            ->search($search)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($location, fn ($q) => $q->where('form_location', $location))
            ->when($teamSize, fn ($q) => $q->where('team_size', $teamSize))
            ->when(self::date($from), fn ($q, $d) => $q->where('created_at', '>=', $d->startOfDay()))
            ->when(self::date($to), fn ($q, $d) => $q->where('created_at', '<=', $d->endOfDay()));
    }

    private static function date(?string $value): ?Carbon
    {
        try {
            return $value ? Carbon::createFromFormat('Y-m-d', $value) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    public function render()
    {
        $query = self::filteredQuery($this->search, $this->status, $this->location, $this->teamSize, $this->from, $this->to);

        return view('livewire.admin.leads', [
            'leads' => (clone $query)->latest()->paginate(15),
            'filtered' => $this->search || $this->status || $this->location || $this->teamSize || $this->from || $this->to,
            'counts' => Lead::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status'),
            'exportUrl' => route('admin.leads.export', array_filter([
                'search' => $this->search, 'status' => $this->status, 'location' => $this->location,
                'team' => $this->teamSize, 'from' => $this->from, 'to' => $this->to,
            ])),
        ]);
    }
}
