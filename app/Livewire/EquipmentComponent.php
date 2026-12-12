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
