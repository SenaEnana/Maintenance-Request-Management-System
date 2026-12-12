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
