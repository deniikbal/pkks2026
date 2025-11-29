<?php

namespace App\Filament\Resources\Documents\Pages;

use App\Filament\Resources\Documents\DocumentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDocument extends EditRecord
{
    protected static string $resource = DocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Set pdf_source_type berdasarkan data yang ada
        if (!empty($data['file'])) {
            $data['pdf_source_type'] = 'file';
        } elseif (!empty($data['link'])) {
            $data['pdf_source_type'] = 'link';
        } else {
            $data['pdf_source_type'] = 'file'; // default
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Hapus field yang tidak dipilih berdasarkan pdf_source_type
        if ($data['pdf_source_type'] === 'file') {
            unset($data['link']);
        } elseif ($data['pdf_source_type'] === 'link') {
            unset($data['file']);
        }

        unset($data['pdf_source_type']); // Hapus field temporary ini

        return $data;
    }
}
