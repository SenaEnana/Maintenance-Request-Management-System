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

