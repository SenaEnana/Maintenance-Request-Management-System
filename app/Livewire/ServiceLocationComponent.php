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

