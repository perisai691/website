<?php

namespace App\Filament\Resources\Teams\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class TeamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),
                    
                TextInput::make('position')
                    ->label('Jabatan')
                    ->required()
                    ->maxLength(255),

                TextInput::make('instagram_url')
                    ->label('Link Instagram')
                    ->url() // Validasi format URL
                    ->placeholder('https://instagram.com/username')
                    ->prefixIcon('heroicon-m-camera'), // Ikon kamera untuk IG
                    
                TextInput::make('linkedin_url')
                    ->label('Link LinkedIn')
                    ->url() // Validasi format URL
                    ->placeholder('https://linkedin.com/in/username')
                    ->prefixIcon('heroicon-m-briefcase'), // Ikon tas untuk LinkedIn

                FileUpload::make('image')
                    ->label('Foto Profil')
                    ->image()
                    ->directory('teams')
                    ->nullable(), // Sesuai migrasi yang nullable
            ]);
    }
}