<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Pilih Unit Bisnisnya (Kopi, Bibit, dsb)
                Select::make('business_unit_id')
                    ->relationship('business_unit', 'name')
                    ->required(),

                TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', str()->slug($state))),

                TextInput::make('slug')
                    ->required()
                    ->disabled()
                    ->dehydrated(),

                TextInput::make('price')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                // Kolom untuk naruh link Shopee
                TextInput::make('shopee_url')
                    ->label('Link Produk Shopee')
                    ->url()
                    ->placeholder('https://shopee.co.id/produk-kopi-perisai'),

                FileUpload::make('image')
                    ->image()
                    ->directory('products'),

                Toggle::make('is_featured')
                    ->label('Tampilkan di Halaman Utama?'),

                RichEditor::make('description')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}