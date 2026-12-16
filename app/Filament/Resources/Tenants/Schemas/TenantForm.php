<?php

namespace App\Filament\Resources\Tenants\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TenantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                Select::make('theme_version_id')
                    ->relationship('themeVersion', 'id'),
                TextInput::make('logo'),
                TextInput::make('favicon'),
                Textarea::make('meta')
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('address'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('lat'),
                TextInput::make('lon'),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('whatsapp'),
                Toggle::make('is_published')
                    ->required(),
            ]);
    }
}
