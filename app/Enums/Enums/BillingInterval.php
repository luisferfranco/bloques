<?php

namespace App\Enums\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum BillingInterval: string implements HasLabel, HasColor
{
  case Monthly = 'monthly';
  case Yearly  = 'yearly';

  public function hasLabel(): string {
    return match($this) {
      self::Monthly => 'Monthly',
      self::Yearly  => 'Yearly',
    };
  }

  public function hasColor(): string {
    return match($this) {
      self::Monthly => 'primary',
      self::Yearly  => 'success',
    };
  }
}
