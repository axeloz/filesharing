<?php

namespace App\Filament\Resources\Bundles\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BundleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('slug'),
                TextEntry::make('title')
                    ->placeholder('-'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('fullsize')
                    ->numeric(),
                TextEntry::make('max_downloads')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('downloads')
                    ->numeric(),
                IconEntry::make('completed')
                    ->boolean(),
                TextEntry::make('expiry')
                    ->numeric(),
                TextEntry::make('expires_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('preview_link')
                    ->placeholder('-'),
                TextEntry::make('download_link')
                    ->placeholder('-'),
                TextEntry::make('deletion_link')
                    ->placeholder('-'),
                TextEntry::make('user_uuid')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
