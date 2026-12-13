<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'name'),
                TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('landing_path')
                    ->label('Landing page')
                    ->placeholder('/erp')
                    ->helperText('Opsional. Tautan menuju landing page khusus produk.'),
                TextInput::make('sku')
                    ->label('SKU'),
                Textarea::make('summary')
                    ->columnSpanFull(),
                RichEditor::make('description')
                    ->columnSpanFull(),
                KeyValue::make('specifications')->columnSpanFull(),
                TextInput::make('price')
                    ->numeric()
                    ->prefix('Rp'),
                TextInput::make('stock')
                    ->numeric(),
                FileUpload::make('images')->image()->multiple()->reorderable()->columnSpanFull(),
                Toggle::make('is_featured')
                    ->required(),
                Select::make('status')
                    ->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])
                    ->required()
                    ->default('draft'),
                DateTimePicker::make('published_at'),
            ]);
    }
}
