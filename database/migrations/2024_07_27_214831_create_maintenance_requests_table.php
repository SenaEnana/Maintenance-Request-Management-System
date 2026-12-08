<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('maintenance_requests')) {
            Schema::create('maintenance_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('customers');
                $table->foreignId('equipment_id')->constrained('equipments');
                $table->foreignId('request_type_id')->constrained('request_types')->cascadeOnDelete();
                $table->text('description');
                $table->enum('status', ['Pending', 'Completed']);
                $table->timestamps();
            });

            return;
        }

        Schema::table('maintenance_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('maintenance_requests', 'customer_id')) {
                $table->foreignId('customer_id')->constrained('customers');
            }
            if (!Schema::hasColumn('maintenance_requests', 'equipment_id')) {
                $table->foreignId('equipment_id')->constrained('equipments');
            }
            if (!Schema::hasColumn('maintenance_requests', 'request_type_id')) {
                $table->foreignId('request_type_id')->constrained('request_types')->cascadeOnDelete();
            }
            if (!Schema::hasColumn('maintenance_requests', 'description')) {
                $table->text('description');
            }
            if (!Schema::hasColumn('maintenance_requests', 'status')) {
                $table->enum('status', ['Pending', 'Completed']);
            }
            if (!Schema::hasColumn('maintenance_requests', 'created_at') && !Schema::hasColumn('maintenance_requests', 'updated_at')) {
                $table->timestamps();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_requests');
    }
};