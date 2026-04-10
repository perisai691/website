<?php

namespace App\Filament\Resources\Teams\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Actions\EditAction; 
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class TeamsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->circular(),

                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('position')
                    ->label('Jabatan')
                    ->sortable(),

                // Kolom URL dengan ikon agar rapi
                TextColumn::make('instagram_url')
                    ->label('IG')
                    ->icon('heroicon-m-camera')
                    ->color('primary')
                    ->formatStateUsing(fn () => 'Visit') // Ganti teks URL yang panjang jadi "Visit"
                    ->url(fn ($record) => $record->instagram_url, true) // Klik buka tab baru
                    ->placeholder('No Link'),

                TextColumn::make('linkedin_url')
                    ->label('LinkedIn')
                    ->icon('heroicon-m-briefcase')
                    ->color('info')
                    ->formatStateUsing(fn () => 'Visit')
                    ->url(fn ($record) => $record->linkedin_url, true)
                    ->placeholder('No Link'),
            ])
            ->actions([ 
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([ 
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}