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

    public function markCompleted(int $id): void
    {
        $request = MaintenanceRequest::findOrFail($id);
        $request->update(['status' => 'Completed']);

        $this->dispatch('toast', type: 'success', message: "Request #{$id} marked as completed.");
    }

    public function deleteRequest(int $id): void
    {
        MaintenanceRequest::findOrFail($id)->delete();

        $this->dispatch('toast', type: 'info', message: "Request #{$id} removed.");
    }

    public function render()
    {
        $requests = MaintenanceRequest::query()
            ->with(['customer', 'equipment', 'requestType'])
            ->when($this->statusFilter !== 'all', fn ($q) => $q->where('status', $this->statusFilter))
            ->when(trim($this->search) !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(function ($sub) use ($term) {
                    $sub->where('description', 'like', $term)
                        ->orWhereHas('customer', fn ($q) => $q->where('first_name', 'like', $term)->orWhere('last_name', 'like', $term))
                        ->orWhereHas('equipment', fn ($q) => $q->where('name', 'like', $term));
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.request-list', [
            'requests' => $requests,
        ])->layout('layouts.app');
    }
}