<?php

namespace App\Services;

use App\Models\Document;
use App\Models\DocumentTag;
use App\Models\DocumentVersion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class DocumentFileService
{
    public function storeUploadedFile(UploadedFile $file, string $directory = 'documents'): array
    {
        $disk = 'local';
        $storedFilename = Str::uuid()->toString().'.'.strtolower($file->getClientOriginalExtension());
        $filePath = $file->storeAs($directory, $storedFilename, $disk);
        $checksum = hash_file('sha256', $file->getRealPath());

        return [
            'original_filename' => $file->getClientOriginalName(),
            'stored_filename' => $storedFilename,
            'file_path' => $filePath,
            'disk' => $disk,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'checksum' => $checksum,
        ];
    }

    public function recordVersion(Document $document, array $fileMeta, int $userId, ?string $notes = null): DocumentVersion
    {
        return DocumentVersion::create([
            'document_id' => $document->id,
            'version_number' => $document->version_number ?: '1.0',
            'original_filename' => $fileMeta['original_filename'],
            'stored_filename' => $fileMeta['stored_filename'],
            'file_path' => $fileMeta['file_path'],
            'disk' => $fileMeta['disk'],
            'mime_type' => $fileMeta['mime_type'],
            'file_size' => $fileMeta['file_size'],
            'checksum' => $fileMeta['checksum'],
            'uploaded_by' => $userId,
            'notes' => $notes,
        ]);
    }

    public function syncTags(Document $document, ?string $rawTags): void
    {
        if ($rawTags === null) {
            return;
        }

        $tagIds = collect(explode(',', $rawTags))
            ->map(fn (string $t) => trim($t))
            ->filter()
            ->unique()
            ->map(function (string $name) {
                $slug = Str::slug($name);
                $tag = DocumentTag::query()->firstOrCreate(
                    ['slug' => $slug],
                    ['name' => $name]
                );

                return $tag->id;
            })
            ->all();

        $document->tags()->sync($tagIds);
    }
}
