<?php

namespace App\Filament\Resources\Documents\Pages;

use App\Filament\Resources\Documents\DocumentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDocument extends CreateRecord
{
    protected static string $resource = DocumentResource::class;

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
