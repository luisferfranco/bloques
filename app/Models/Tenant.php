<?php

namespace App\Models;

use App\Enums\SubscriptionStatus;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Guarded([])]
class Tenant extends Model
{
    public function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_published' => 'boolean',
            'meta' => 'array',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('is_owner')
            ->withTimestamps();
    }

    public function owner(): BelongsToMany
    {
        return $this->users()->wherePivot('is_owner', true);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    public function themeVersion(): BelongsTo
    {
        return $this->belongsTo(ThemeVersion::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(Block::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function customerNotes(): HasMany
    {
        return $this->hasMany(CustomerNotes::class);
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    public function hasSubscription(string $slug): bool
    {
        return $this->subscriptions()
            ->where('product_id', Product::where('slug', $slug)->first()->id)
            ->exists();
    }

    public function hasCompletedInitialSetup(): bool
    {
        return $this->address !== null
          && $this->lat !== null
          && $this->lon !== null
          && $this->phone !== null
          && $this->whatsapp !== null;
    }

    public function hasActiveSubscription(): bool
    {
        return $this->subscriptions()->where('status', SubscriptionStatus::Active)->exists()
          || $this->subscriptions()->where('status', SubscriptionStatus::Trialing)->exists();
    }
}
