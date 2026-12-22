<?php

use App\Models\Customer;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Vehicle;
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
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Tenant::class)
                ->cascadeOnDelete()
                ->constrained();
            $table->foreignIdFor(Customer::class)
                ->cascadeOnDelete()
                ->constrained();
            $table->foreignIdFor(Vehicle::class)
                ->cascadeOnDelete()
                ->constrained();
            $table->string('order_number');
            $table->enum('status',
                ['received', 'diagnosing', 'awaiting_approval', 'approved', 'in_progress', 'on_hold', 'completed', 'delivered', 'cancelled'])
                ->default('received');
            $table->foreignIdFor(User::class, 'opened_by')
                ->nullable()
                ->constrained('users');
            $table->foreignIdFor(User::class, 'assigned_to')
                ->nullable()
                ->constrained('users');
            $table->timestamp('opened_at');
            $table->timestamp('promised_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->unsignedInteger('odometer')->nullable();
            $table->enum('fuel_level', ['empty', 'quarter', 'half', 'three_quarters', 'full'])
                ->nullable();
            $table->text('customer_complaint');
            $table->text('diagnosis')->nullable();
            $table->text('work_performed')->nullable();
            $table->text('internal_notes')->nullable();
            $table->bigInteger('subtotal');
            $table->bigInteger('discount');
            $table->bigInteger('tax');
            $table->bigInteger('total');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
