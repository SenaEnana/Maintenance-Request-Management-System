<?php

namespace App\Livewire;

use App\Models\Location;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class ServiceLocationComponent extends Component
{
    use WithPagination;

    public string $location_id = '';
    public string $name = '';
    public string $street = '';

    protected function rules(): array
    {
        return [
            'location_id' => ['required', 'string', 'max:50', Rule::unique('locations', 'location_id')],
            'name' => ['required', 'string', 'max:150'],
            'street' => ['required', 'string', 'max:255'],
        ];
    }

    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function submit(): void
    {
        $validated = $this->validate();

        Location::create($validated);

        $this->reset(['location_id', 'name', 'street']);

        session()->flash('message', 'Service location added successfully.');
        $this->dispatch('toast', type: 'success', message: 'Service location added successfully.');
    }

    public function deleteLocation(int $id): void
    {
        Location::findOrFail($id)->delete();

        $this->dispatch('toast', type: 'info', message: 'Service location removed.');
    }

    public function render()
    {
        return view('livewire.service-location-component', [
            'locations' => Location::latest()->paginate(8),
        ])->layout('layouts.app');
    }
}