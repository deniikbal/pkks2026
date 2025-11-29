<?php

namespace App\Filament\Resources\Documents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class DocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->name),

                TextColumn::make('category.name')
                    ->searchable()
                    ->sortable()
                    ->badge(),

                IconColumn::make('file')
                    ->label('Has File')
                    ->boolean()
                    ->getStateUsing(fn ($record) => !empty($record->file)),

                IconColumn::make('link')
                    ->label('Has Link')
                    ->boolean()
                    ->getStateUsing(fn ($record) => !empty($record->link)),

                TextColumn::make('order')
                    ->sortable()
                    ->numeric(),

                IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                TernaryFilter::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->trueLabel('Active documents')
                    ->falseLabel('Inactive documents')
                    ->native(false),
            ])
            ->recordActions([
                ViewAction::make()
                    ->url(fn ($record) => route('documents.show', $record))
                    ->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('order', 'asc');
    }
}
