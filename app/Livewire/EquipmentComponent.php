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

