<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\MaintenanceRequest;
use App\Models\Technician;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $recentRequests = MaintenanceRequest::with(['customer', 'requestType'])
            ->latest()
            ->take(6)
            ->get();

        $customerRequestCounts = MaintenanceRequest::query()
            ->selectRaw('customer_id, COUNT(*) as total')
            ->groupBy('customer_id')
            ->with('customer:id,first_name,last_name')
            ->get()
            ->map(fn ($row) => [
                'label' => trim(($row->customer->first_name ?? 'Unknown') . ' ' . ($row->customer->last_name ?? '')),
                'total' => (int) $row->total,
            ]);

        return view('livewire.dashboard', [
            'customerCount' => Customer::count(),
            'technicianCount' => Technician::count(),
            'maintenanceRequestCount' => MaintenanceRequest::count(),
            'pendingCount' => MaintenanceRequest::where('status', 'Pending')->count(),
            'recentRequests' => $recentRequests,
            'customerRequestCounts' => $customerRequestCounts,
        ])->layout('layouts.app');
    }
}