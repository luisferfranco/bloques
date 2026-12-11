<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum SubscriptionStatus: string implements HasLabel, HasColor
{
  case Trialing = 'trialing';
  case Active   = 'active';
  case PastDue  = 'past_due';
  case Canceled = 'canceled';
  case Expired  = 'expired';

  public function hasLabel(): string {
    return match($this) {
      self::Trialing => 'Trialing',
      self::Active   => 'Active',
      self::PastDue  => 'Past Due',
      self::Canceled => 'Canceled',
      self::Expired  => 'Expired',
    };
  }

  public function hasColor(): string {
    return match($this) {
      self::Trialing => 'primary',
      self::Active   => 'success',
      self::PastDue  => 'warning',
      self::Canceled => 'danger',
      self::Expired  => 'secondary',
    };
  }
}
