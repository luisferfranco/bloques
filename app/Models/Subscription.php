<?php

namespace App\Models;

use App\Enums\Enums\BillingInterval;
use App\Models\Offer;
use App\Models\Tenant;
use App\Enums\SubscriptionStatus;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Guarded([])]
class Subscription extends Model
{
  public function casts(): array {
    return [
      'status'                => SubscriptionStatus::class,
      'billing_interval'      => BillingInterval::class,
      'cancel_at_period_end'  => 'boolean',
      'trial_starts_at'       => 'date',
      'trial_ends_at'         => 'date',
      'current_period_start'  => 'date',
      'current_period_end'    => 'date',
      'canceled_at'           => 'date',
      'ended_at'              => 'date',
    ];
  }

  public function tenant(): BelongsTo
   {
    return $this->belongsTo(Tenant::class);
  }
  public function offer(): BelongsTo {
    return $this->belongsTo(Offer::class);
  }
}
