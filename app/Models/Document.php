<?php

namespace App\Models;

use App\Traits\HasDocuments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;


class Document extends Model
{
    use HasFactory, SoftDeletes, HasDocuments;

    protected $fillable = [
        'model_type',
        'model_id',
        'file_name',
        'file_path',
        'file_type',
        'extension',
        'file_size',
        'disk',
        'visibility',
        'uploaded_at',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
    ];

    // Polymorphic relationship: belongs to any model
    public function model()
    {
        return $this->morphTo();
    }

    public function getUrlAttribute(): ?string
    {
        return $this->file_path ? Storage::disk($this->disk)->url($this->file_path) : null;
    }

    public function isImage(): bool
    {
        return str_starts_with($this->file_type ?? '', 'image/');
    }
}