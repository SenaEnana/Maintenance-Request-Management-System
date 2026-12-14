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

    protected function rules(): array
    {
        return [
            'technician_id' => ['required', 'string', 'max:50', Rule::unique('technicians', 'technician_id')],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('technicians', 'email')],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
            'job_type_id' => ['required', 'exists:job_types,id'],
            'location_id' => ['required', 'exists:locations,id'],
        ];
    }

    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function submit(): void
    {
        $validated = $this->validate();

        Technician::create([
            ...$validated,
            'password' => Hash::make(Str::random(16)),
        ]);

        $this->reset([
            'technician_id',
            'first_name',
            'last_name',
            'email',
            'phone',
            'job_type_id',
            'location_id',
        ]);

        session()->flash('message', 'Technician created successfully.');
        $this->dispatch('toast', type: 'success', message: 'Technician created successfully.');
    }

    public function render()
    {
        return view('livewire.technician-component', [
            'jobTypes' => JobType::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ])->layout('layouts.app');
    }
}