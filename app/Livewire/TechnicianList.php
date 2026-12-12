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
