<?php

namespace App\Filament\Resources\Files\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FileInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('uuid')
                    ->label('UUID'),
                TextEntry::make('original')
                    ->placeholder('-'),
                TextEntry::make('filename')
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->placeholder('-'),
                TextEntry::make('hash')
                    ->placeholder('-'),
                TextEntry::make('fullpath')
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('filesize')
                    ->placeholder('-'),
                TextEntry::make('bundle_slug'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
