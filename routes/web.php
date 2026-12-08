<?php

use App\Livewire\CustomerComponent;
use App\Livewire\CustomerList;
use App\Livewire\Dashboard;
use App\Livewire\EquipmentComponent;
use App\Livewire\JobTypeComponent;
use App\Livewire\RequestComponent;
use App\Livewire\RequestList;
use App\Livewire\RequestTypeComponent;
use App\Livewire\ServiceLocationComponent;
use App\Livewire\TechnicianComponent;
use App\Livewire\TechnicianList;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => config('fortify.middleware', ['web'])], base_path('routes/sub/fortify.php'));
Route::group(['middleware' => config('jetstream.middleware', ['web'])], base_path('routes/sub/jetstream.php'));

Route::get('/', fn () => redirect()->route('dashboard'));
Route::view('/welcome', 'welcome')->name('welcome');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/customers', CustomerComponent::class)->name('customer-component');
    Route::get('/customer-list', CustomerList::class)->name('customer-list');
    Route::get('/technicians', TechnicianComponent::class)->name('technician-component');
    Route::get('/technician-list', TechnicianList::class)->name('technician-list');
    Route::get('/requests', RequestComponent::class)->name('request-component');
    Route::get('/request-list', RequestList::class)->name('request-list');
    Route::get('/job-types', JobTypeComponent::class)->name('job-type-component');
    Route::get('/service-locations', ServiceLocationComponent::class)->name('service-location-component');
    Route::get('/equipments', EquipmentComponent::class)->name('equipment-component');
    Route::get('/request-types', RequestTypeComponent::class)->name('request-type-component');
});