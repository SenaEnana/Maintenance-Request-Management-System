<?php

namespace App\Livewire;

use App\Models\JobType;
use App\Models\Location;
use App\Models\Technician;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;

class TechnicianComponent extends Component
{
    public string $technician_id = '';
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $phone = '';
    public string $job_type_id = '';
    public string $location_id = '';

