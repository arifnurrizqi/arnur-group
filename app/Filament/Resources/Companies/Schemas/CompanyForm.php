<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('domain')
                    ->required(),
                Select::make('type')
                    ->options(['group' => 'Group', 'business' => 'Business'])
                    ->required()
                    ->default('business'),
                TextInput::make('tagline'),
                TextInput::make('logo'),
                ColorPicker::make('primary_color')
                    ->required()
                    ->default('#113d2d'),
                ColorPicker::make('accent_color')
                    ->required()
                    ->default('#c8e879'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('instagram'),
                KeyValue::make('seo_settings')->columnSpanFull(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
