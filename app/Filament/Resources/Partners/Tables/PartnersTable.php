<?php

namespace App\Filament\Resources\Partners\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class PartnersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo Partner')
                    ->circular(),

                TextColumn::make('name')
                    ->label('Nama Mitra')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge() // Membuat tampilan kategori lebih manis dengan badge
                    ->color('gray'),
            ])
            ->filters([
                //
            ])
            ->recordActions([ // Mengikuti gaya GalleriesTable kamu
                EditAction::make(),
            ])
            ->toolbarActions([ // Mengikuti gaya GalleriesTable kamu
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}