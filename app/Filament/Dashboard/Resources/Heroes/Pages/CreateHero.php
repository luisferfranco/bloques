<?php

namespace App\Filament\Dashboard\Resources\Heroes\Pages;

use App\Filament\Dashboard\Resources\Heroes\HeroResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHero extends CreateRecord
{
    protected static string $resource = HeroResource::class;
}
