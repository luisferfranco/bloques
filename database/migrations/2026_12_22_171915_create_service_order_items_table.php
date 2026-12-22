<?php

use App\Models\ServiceOrder;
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
        Schema::create('service_order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(ServiceOrder::class)
                ->constrained('service_orders')
                ->cascadeOnDelete();
            $table->enum('type', ['labor', 'part', 'service', 'other']);
            $table->string('description');
            $table->decimal('quantity', 10, 2);
            $table->bigInteger('unit_price');
            $table->bigInteger('discount');
            $table->decimal('tax_rate', 5, 2);
            $table->bigInteger('total');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_order_items');
    }
};
