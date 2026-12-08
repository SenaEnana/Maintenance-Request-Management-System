<?php

namespace App\Livewire;

use App\Models\MaintenanceRequest;
use Livewire\Component;
use Livewire\WithPagination;

class RequestList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'all';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $requests = MaintenanceRequest::query()
            ->with(['customer', 'equipment', 'requestType'])
            ->when($this->statusFilter !== 'all', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when(trim($this->search) !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(function ($sub) use ($term) {
                    $sub->where('description', 'like', $term)
                        ->orWhereHas('customer', function ($q) use ($term) {
                            $q->where('first_name', 'like', $term)
                                ->orWhere('last_name', 'like', $term);
                        })
                        ->orWhereHas('equipment', function ($q) use ($term) {
                            $q->where('name', 'like', $term);
                        });
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.request-list', [
            'requests' => $requests,
        ])->layout('layouts.app');
    }
}