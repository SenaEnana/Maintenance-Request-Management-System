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

    public function submit(): void
    {
        $validated = $this->validate();

        JobType::create($validated);

        $this->reset(['job_type_id', 'name', 'description']);

        session()->flash('message', 'Job type added successfully.');
        $this->dispatch('toast', type: 'success', message: 'Job type added successfully.');
    }

    public function deleteJobType(int $id): void
    {
        JobType::findOrFail($id)->delete();

        $this->dispatch('toast', type: 'info', message: 'Job type removed.');
    }

    public function render()
    {
        return view('livewire.job-type-component', [
            'jobTypes' => JobType::latest()->paginate(8),
        ])->layout('layouts.app');
    }
}