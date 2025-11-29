<?php

namespace App\Filament\Resources\Documents\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Document Information')
                    ->columnSpan('full')
                    ->schema([
                        Select::make('category_id')
                            ->label('Category')
                            ->options(Category::query()->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpan('full'),

                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Internal name for the document')
                            ->columnSpan('full'),

                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Display title shown to users')
                            ->columnSpan('full'),

                        Textarea::make('description')
                            ->rows(5)
                            ->columnSpan('full'),
                    ])->columns(1),

                Section::make('PDF Source')
                    ->columnSpan('full')
                    ->description('Upload a PDF file OR provide an external link (not both)')
                    ->schema([
                        FileUpload::make('file')
                            ->label('Upload PDF File')
                            ->disk('public')
                            ->directory('documents')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(51200)
                            ->helperText('Maximum file size: 50MB')
                            ->columnSpan('full'),

                        TextInput::make('link')
                            ->label('External PDF Link')
                            ->url()
                            ->maxLength(255)
                            ->helperText('Alternative: provide a URL to an external PDF')
                            ->columnSpan('full'),
                    ])->columns(1),

                Section::make('Settings')
                    ->columnSpan('full')
                    ->schema([
                        TextInput::make('order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Used for sorting documents within category')
                            ->columnSpan('full'),

                        Toggle::make('is_active')
                            ->default(true)
                            ->helperText('Only active documents will be visible on the public site')
                            ->columnSpan('full'),
                    ])->columns(1),
            ]);
    }
}
