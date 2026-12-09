<?php

namespace App\Livewire;

use App\Models\JobType;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class JobTypeComponent extends Component
{
    use WithPagination;

    public string $job_type_id = '';
    public string $name = '';
    public string $description = '';
