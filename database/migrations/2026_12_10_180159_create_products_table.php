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
    Schema::create('products', function (Blueprint $table) {
      $table->id();
      $table->string('slug')->unique();
      $table->string('name');
      $table->text('description')->nullable();
      $table->enum('billing_type', ['one-time', 'subscription'])->nullable();
      $table->decimal('monthly_price', 8, 2)->nullable();
      $table->decimal('yearly_price', 8, 2)->nullable();
      $table->decimal('one_time_price', 8, 2)->nullable();
      $table->integer('trial_days')->nullable();
      $table->boolean('is_featured')->default(false);
      $table->boolean('is_active')->default(true);
      $table->integer('sort_order')->default(0);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('products');
  }
};
