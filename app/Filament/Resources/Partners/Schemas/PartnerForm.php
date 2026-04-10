<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Mitra')
                    ->required(),

                TextInput::make('category')
                    ->label('Kategori')
                    ->placeholder('Contoh: Instansi Pemerintah'),

                FileUpload::make('logo')
                    ->label('Logo Partner')
                    ->image()
                    ->directory('partners')
                    ->required(),
            ]);
    }
}