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

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            // Jika user memilih file upload, hapus link
            if ($model->file && !empty($model->file)) {
                $model->link = null;
            }
            // Jika user memilih link, hapus file
            elseif ($model->link && !empty($model->link)) {
                $model->file = null;
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getFileUrlAttribute(): ?string
    {
        if ($this->file) {
            // Use dedicated PDF endpoint for proper serving
            return route('documents.pdf', $this);
        }

        return null;
    }

    public function getPdfSourceAttribute(): ?string
    {
        if ($this->link) {
            return $this->link;
        }

        if ($this->file) {
            return $this->file_url;
        }

        return null;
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
