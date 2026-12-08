<?php

namespace App\Livewire;

use App\Models\Equipment;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class EquipmentComponent extends Component
{
    use WithPagination;

    public string $equipment_id = '';
    public string $name = '';

    protected function rules(): array
    {
        return [
            'equipment_id' => ['required', 'string', 'max:50', Rule::unique('equipments', 'equipment_id')],
            'name' => ['required', 'string', 'max:150'],
        ];
    }

    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function submit(): void
    {
        $validated = $this->validate();

        Equipment::create($validated);

        $this->reset(['equipment_id', 'name']);

        session()->flash('message', 'Equipment added successfully.');
        $this->dispatch('toast', type: 'success', message: 'Equipment added successfully.');
    }

    public function deleteEquipment(int $id): void
    {
        Equipment::findOrFail($id)->delete();

        $this->dispatch('toast', type: 'info', message: 'Equipment removed.');
    }

    public function render()
    {
        return view('livewire.equipment-component', [
            'equipments' => Equipment::latest()->paginate(8),
        ])->layout('layouts.app');
    }
}