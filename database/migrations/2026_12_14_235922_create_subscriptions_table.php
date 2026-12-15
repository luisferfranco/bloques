<?php

use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Offer;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('subscriptions', function (Blueprint $table) {
      $table->id();

      $table->foreignIdFor(Tenant::class)
        ->constrained()
        ->cascadeOnDelete();
      $table->foreignIdFor(Offer::class)
        ->constrained()
        ->cascadeOnDelete();
      $table->enum('status', ['trialing', 'active', 'past_due', 'canceled', 'expired']);
      $table->enum('billing_interval', ['monthly', 'yearly'])->nullable();
      $table->integer('price_snapshot');
      $table->date('trial_starts_at')->nullable();
      $table->date('trial_ends_at')->nullable();
      $table->date('current_period_start')->nullable();
      $table->date('current_period_end')->nullable();
      $table->boolean('cancel_at_period_end')->default(false);
      $table->date('canceled_at')->nullable();
      $table->date('ended_at')->nullable();

      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('subscriptions');
  }
};
