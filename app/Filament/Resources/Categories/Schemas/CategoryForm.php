<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Category Information')
                    ->columnSpan('full')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state)))
                            ->columnSpan('full'),

                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('URL-friendly version of the name')
                            ->columnSpan('full'),

                        Textarea::make('description')
                            ->rows(5)
                            ->columnSpan('full'),

                        TextInput::make('order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Used for sorting categories'),

                        Toggle::make('is_active')
                            ->default(true)
                            ->helperText('Only active categories will be visible on the public site'),
                    ])->columns(2),
            ]);
    }
}
