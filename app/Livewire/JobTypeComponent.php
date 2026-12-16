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

    protected function rules(): array
    {
        return [
            'job_type_id' => ['required', 'string', 'max:50', Rule::unique('job_types', 'job_type_id')],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:500'],
        ];
    }

    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }
