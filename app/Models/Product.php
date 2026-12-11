<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Guarded([])]
class Product extends Model
{
  public function casts(): array
  {
    return [
      'is_featured'     => 'boolean',
      'is_active'       => 'boolean',
      'trial_days'      => 'integer',
      'monthly_price'   => 'decimal:2',
      'yearly_price'    => 'decimal:2',
      'one_time_price'  => 'decimal:2',
    ];
  }

  public function subscriptions(): HasMany {
    return $this->hasMany(Subscription::class);
  }
}
