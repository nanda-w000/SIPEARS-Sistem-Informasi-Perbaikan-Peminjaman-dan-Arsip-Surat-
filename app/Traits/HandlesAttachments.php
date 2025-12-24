<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesAttachments
{
    protected function storeAttachment(UploadedFile $file): array
    {
        $filename = $file->hashName();
        $originalFilename = $file->getClientOriginalName();
        
        // Store file in the private disk
        Storage::disk('private')->put('attachments/' . $filename, $file->get());

        return [
            'filename' => 'attachments/' . $filename,
            'original_filename' => $originalFilename,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ];
    }

    protected function deleteAttachment(string $path): void
    {
        if (Storage::disk('private')->exists($path)) {
            Storage::disk('private')->delete($path);
        }
    }

    protected function validateAttachment(UploadedFile $file): bool
    {
        $maxSize = 10240; // 10MB in kilobytes
        $allowedTypes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'image/jpeg',
            'image/png',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ];

        return $file->getSize() <= $maxSize * 1024 && in_array($file->getMimeType(), $allowedTypes);
    }
}