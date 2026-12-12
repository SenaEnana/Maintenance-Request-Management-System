<?php

namespace App\Livewire;

use App\Models\Technician;
use Livewire\Component;
use Livewire\WithPagination;

class TechnicianList extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function deleteTechnician(int $id): void
    {
        Technician::findOrFail($id)->delete();

        $this->dispatch('toast', type: 'info', message: "Technician #{$id} removed.");
    }

    public function render()
    {
        $technicians = Technician::query()
            ->with(['location', 'jobType'])
            ->when(trim($this->search) !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(function ($sub) use ($term) {
                    $sub->where('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhereHas('location', fn ($q) => $q->where('name', 'like', $term))
                        ->orWhereHas('jobType', fn ($q) => $q->where('name', 'like', $term));
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.technician-list', [
            'technicians' => $technicians,
        ])->layout('layouts.app');
    }
}