<?php

namespace App\Livewire\Admin;

use App\Models\Lead;
use Livewire\Attributes\On;
use Livewire\Component;

/** Count of leads still marked New, shown next to "Leads" in the sidebar. */
class NewLeadsBadge extends Component
{
    #[On('leads-changed')]
    public function refresh(): void {}

    public function render()
    {
        return view('livewire.admin.new-leads-badge', [
            'count' => Lead::where('status', 'new')->count(),
        ]);
    }
}
