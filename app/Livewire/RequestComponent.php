<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Equipment;
use App\Models\MaintenanceRequest;
use App\Models\RequestType;
use Illuminate\Support\Collection;
use Livewire\Component;

class RequestComponent extends Component
{
    public string $customer_id = '';
    public string $equipment_id = '';
    public string $request_type_id = '';
    public string $description = '';

    public Collection $equipments;
    public Collection $requestTypes;
    public Collection $customers;

    protected function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'equipment_id' => ['required', 'exists:equipments,id'],
            'request_type_id' => ['required', 'exists:request_types,id'],
            'description' => ['required', 'string', 'min:5'],
        ];
    }

    public function mount(): void
    {
        $this->loadOptions();
    }

    protected function loadOptions(): void
    {
        $this->equipments = Equipment::orderBy('name')->get();
        $this->requestTypes = RequestType::orderBy('name')->get();
        $this->customers = Customer::orderBy('first_name')->get();
    }

    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function submit(): void
    {
        $validated = $this->validate();

        MaintenanceRequest::create([
            ...$validated,
            'status' => MaintenanceRequest::STATUS_PENDING,
        ]);

        $this->reset(['customer_id', 'equipment_id', 'request_type_id', 'description']);
        $this->loadOptions();

        session()->flash('message', 'Maintenance request created successfully.');
        $this->dispatch('toast', type: 'success', message: 'Maintenance request created.');
    }

    public function render()
    {
        return view('livewire.request-component', [
            'requests' => MaintenanceRequest::with(['equipment', 'requestType', 'customer'])
                ->latest()
                ->get(),
        ])->layout('layouts.app');
    }
}