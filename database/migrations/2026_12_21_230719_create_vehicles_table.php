<?php

use App\Models\Customer;
use App\Models\Tenant;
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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Tenant::class, 'tenant_id')
                ->cascadeOnDelete()
                ->constrained('tenants');
            $table->foreignIdFor(Customer::class, 'customer_id')
                ->cascadeOnDelete()
                ->constrained('customers');
            $table->string('make');
            $table->string('model');
            $table->string('version')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('color')->nullable();
            $table->string('license_plate')->nullable();
            $table->string('vin')->nullable();
            $table->string('fuel_type')->nullable();
            $table->string('transmission')->nullable();
            $table->enum('hologram', ['exempt', '00', '0', '1', '2'])
                ->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
