<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'title',
        'file',
        'link',
        'description',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order' => 'integer',
            'category_id' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getFileUrlAttribute(): ?string
    {
        if ($this->file) {
            return Storage::url($this->file);
        }

        return null;
    }

    public function getPdfSourceAttribute(): ?string
    {
        return $this->link ?: $this->file_url;
    }

    public function hasFile(): bool
    {
        return !empty($this->file);
    }

    public function hasLink(): bool
    {
        return !empty($this->link);
    }
}
