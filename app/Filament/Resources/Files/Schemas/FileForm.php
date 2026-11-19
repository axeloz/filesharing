<?php

namespace App\Filament\Resources\Files\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('original'),
                TextInput::make('filename'),
                TextInput::make('status'),
                TextInput::make('hash'),
                Textarea::make('fullpath')
                    ->columnSpanFull(),
                TextInput::make('filesize'),
                TextInput::make('bundle_slug')
                    ->required(),
            ]);
    }
}
