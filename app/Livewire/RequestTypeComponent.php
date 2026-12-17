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

    protected function rules(): array
    {
        return [
            'request_type_id' => ['required', 'string', 'max:50', Rule::unique('request_types', 'request_type_id')],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:500'],
        ];
    }

    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    public function submit(): void
    {
        $validated = $this->validate();

        RequestType::create($validated);

        $this->reset(['request_type_id', 'name', 'description']);

        session()->flash('message', 'Request type added successfully.');
        $this->dispatch('toast', type: 'success', message: 'Request type added successfully.');
    }

    public function deleteRequestType(int $id): void
    {
        RequestType::findOrFail($id)->delete();

        $this->dispatch('toast', type: 'info', message: 'Request type removed.');
    }

    public function render()
    {
        return view('livewire.request-type-component', [
            'requestTypes' => RequestType::latest()->paginate(8),
        ])->layout('layouts.app');
    }
}