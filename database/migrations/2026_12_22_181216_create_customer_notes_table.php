<?php

use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Models\Tenant;
use App\Models\User;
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
        Schema::create('customer_notes', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Tenant::class)
                ->constrained()
                ->onDelete('cascade');
            $table->foreignIdFor(Customer::class)
                ->constrained()
                ->onDelete('cascade');
            $table->foreignIdFor(User::class)
                ->nullable()
                ->constrained()
                ->onDelete('cascade');
            $table->foreignIdFor(ServiceOrder::class)
                ->nullable()
                ->constrained()
                ->onDelete('cascade');
            $table->enum('type', ['call', 'quote', 'visit', 'interaction', 'note', 'customer_approval'])
                ->default('interaction');
            $table->text('content');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_notes');
    }
};
