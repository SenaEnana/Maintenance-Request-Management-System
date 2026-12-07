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

