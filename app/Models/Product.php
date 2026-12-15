<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Offer;

#[Guarded([])]
class Product extends Model
{
  public function offers(): BelongsToMany {
    return $this->belongsToMany(Offer::class);
  }
}
