<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Kegiatan')
                    ->placeholder('Contoh: Pelatihan Karyawan Wonosobo')
                    ->required(),

                FileUpload::make('image')
                    ->label('Foto Gallery')
                    ->image() // Memastikan yang diupload adalah gambar
                    ->directory('gallery') // Akan disimpan di storage/app/public/gallery
                    ->required()
                    ->imageEditor(), // Fitur opsional agar admin bisa crop gambar
            ]);
    }
}