<?php

namespace App\Traits;

use App\Models\Document;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasDocuments
{
    public function documents()
    {
        return $this->morphMany(Document::class, 'model');
    }

    /**
     * Upload one or multiple files and attach them to the model
     *
     * @param UploadedFile|array $files
     * @param string $disk = 'public'
     * @param string $pathPrefix = 'documents'
     * @return Collection|Document
     */
    public function uploadDocuments($files, string $disk = 'public', string $pathPrefix = 'documents'): \Illuminate\Support\Collection
    {
        if (! is_array($files)) {
            $files = [$files];
        }

        return collect($files)->map(function (UploadedFile $file) use ($disk, $pathPrefix) {
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $mimeType = $file->getMimeType();
            $size = $file->getSize();

            // Generate unique path: documents/2025/12/uuid-originalname.ext
            $datePath = now()->format('Y/m');
            $fileName = Str::uuid() . '-' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
            $fullPath = "{$pathPrefix}/{$datePath}/{$fileName}";

            // Store the file
            $storedPath = $file->storeAs($pathPrefix . '/' . $datePath, $fileName, $disk);

            // Create the record
            return $this->documents()->create([
                'file_name'   => $originalName,
                'file_path'   => $storedPath,
                'file_type'   => $mimeType,
                'extension'   => $extension,
                'file_size'   => $size,
                'disk'        => $disk,
                'visibility'  => 'public', 
                'uploaded_at' => now(),
            ]);
        });
    }

    /**
     * Delete a document by ID or path
     */
    public function deleteDocument(Document|int|string $document): bool
    {
        if (is_int($document) || is_string($document)) {
            $document = $this->documents()->findOrFail($document);
        }

        if ($document->file_path && Storage::disk($document->disk)->exists($document->file_path)) {
            Storage::disk($document->disk)->delete($document->file_path);
        }

        return $document->delete();
    }
}