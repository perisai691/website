<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
{
    return $schema
        ->components([
            TextInput::make('title')
                ->label('Judul Artikel')
                ->required(), // Hapus live() dan afterStateUpdated()

            // Hapus total TextInput::make('slug') di sini

            Select::make('category')
                ->options([
                    'Berita' => 'Berita',
                    'Kegiatan' => 'Kegiatan',
                    'Edukasi' => 'Edukasi',
                ])
                ->required(),

            FileUpload::make('thumbnail')
                ->image()
                ->directory('articles')
                ->required(),

            RichEditor::make('content')
                ->label('Isi Artikel')
                ->required()
                ->columnSpanFull(),
        ]);
}
}