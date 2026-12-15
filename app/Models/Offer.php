<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Product;
use Illuminate\Database\Eloquent\Attributes\Guarded;

#[Guarded([])]
class Offer extends Model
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

  public function products(): BelongsToMany {
    return $this->belongsToMany(Product::class);
  }
}
