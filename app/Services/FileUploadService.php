<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * Upload report photo
     */
    public function uploadReportPhoto(UploadedFile $file): string
    {
        return $this->upload($file, 'reports');
    }

    /**
     * Upload schedule image
     */
    public function uploadScheduleImage(UploadedFile $file): string
    {
        return $this->upload($file, 'schedules');
    }

    /**
     * Generic upload method
     */
    private function upload(UploadedFile $file, string $folder): string
    {
        $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $disk = config('filesystems.default');

        $path = Storage::disk($disk)->putFileAs(
            $folder,
            $file,
            $fileName
        );

        return $path;
    }

    /**
     * Delete file
     */
    public function deleteFile(string $path): bool
    {
        if (!$path || !Storage::disk(config('filesystems.default'))->exists($path)) {
            return false;
        }

        return Storage::disk(config('filesystems.default'))->delete($path);
    }

    /**
     * Get file URL
     */
    public function getFileUrl(string $path): string
    {
        return Storage::disk(config('filesystems.default'))->url($path);
    }
}
