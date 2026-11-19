<?php

namespace App\Filament\Resources\Bundles\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BundleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('password')
                    ->password(),
                TextInput::make('fullsize')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('max_downloads')
                    ->numeric(),
                TextInput::make('downloads')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('completed')
                    ->required(),
                TextInput::make('expiry')
                    ->required()
                    ->numeric()
                    ->default(0),
                DateTimePicker::make('expires_at'),
                TextInput::make('preview_link'),
                TextInput::make('download_link'),
                TextInput::make('deletion_link'),
                TextInput::make('user_uuid'),
            ]);
    }
}
