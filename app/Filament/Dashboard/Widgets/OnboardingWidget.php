<?php

namespace App\Filament\Dashboard\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\Widget;

class OnboardingWidget extends Widget
{
  protected string $view = 'filament.dashboard.widgets.onboarding-widget';
  protected int | string | array $columnSpan = 'full';

  protected function getViewData(): array
  {
    return [
      'tenant' => Filament::getTenant(),
    ];
  }
}
