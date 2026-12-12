<?php

namespace App\Livewire;

use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;

class CustomerComponent extends Component
{
    public string $customer_id = '';
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $phone = '';
    public string $location = '';

    protected function rules(): array
    {
        return [
            'customer_id' => ['required', 'string', 'max:50', Rule::unique('customers', 'customer_id')],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('customers', 'email')],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
            'location' => ['required', 'string', 'max:150'],
        ];
    }

    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function submit(): void
    {
        $validated = $this->validate();

        Customer::create([
            ...$validated,
            'password' => Hash::make(Str::random(16)),
        ]);

        $this->reset(['customer_id', 'first_name', 'last_name', 'email', 'phone', 'location']);

        session()->flash('message', 'Customer created successfully.');
        $this->dispatch('toast', type: 'success', message: 'Customer created successfully.');
    }

    public function render()
    {
        return view('livewire.customer-component')
            ->layout('layouts.app');
    }
}