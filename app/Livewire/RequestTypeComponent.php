<?php

namespace App\Livewire;

use App\Models\RequestType;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class RequestTypeComponent extends Component
{
    use WithPagination;

    public string $request_type_id = '';
    public string $name = '';
    public string $description = '';

