<?php

namespace App\Filament\Resources\Services\Schemas; // SESUAIKAN NAMESPACE INI

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Nama Layanan')
                ->required(),

            TextInput::make('icon')
                ->label('Icon (FontAwesome)')
                ->placeholder('misal: fa-truck'),

            Textarea::make('description')
                ->label('Deskripsi')
                ->required(),

            FileUpload::make('image')
                ->label('Foto Layanan')
                ->image()
                ->directory('services'),
        ]);
    }
}