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

    public function render()
    {
        $customers = Customer::query()
            ->when(trim($this->search) !== '', function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(function ($sub) use ($term) {
                    $sub->where('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('location', 'like', $term);
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.customer-list', [
            'customers' => $customers,
        ])->layout('layouts.app');
    }
}