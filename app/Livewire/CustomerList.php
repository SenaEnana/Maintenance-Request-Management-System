<?php

namespace App\Livewire;

use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerList extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function deleteCustomer(int $id): void
    {
        Customer::findOrFail($id)->delete();

        $this->dispatch('toast', type: 'info', message: "Customer #{$id} removed.");
    }
