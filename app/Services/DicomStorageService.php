<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DicomStorageService
{
    protected string $basePath = 'dicom';
    /**
     * Generate base folder path (patient/study/series)
     */
    public function getBasePath(int $patientId, int $studyId, int $seriesId): string
    {
        return "{$this->basePath}/patient_{$patientId}/study_{$studyId}/series_{$seriesId}";
    }
    /**
     * Create unique folder for an instance (avoid duplicates)
     */
    public function createInstanceFolder(int $patientId, int $studyId, int $seriesId, ?string $customName = null): string
    {
        $base = $this->getBasePath($patientId, $studyId, $seriesId);
        // If folder name not provided, auto-generate
        $folderName = $customName ? Str::slug($customName) : 'instance_' . now()->format('YmdHis');
        // Ensure uniqueness (avoid duplicate folder)
        $folderPath = "{$base}/{$folderName}";
        $counter = 1;
        while (Storage::disk('public')->exists($folderPath)) {
            $folderPath = "{$base}/{$folderName}_{$counter}";
            $counter++;
        }
        Storage::disk('public')->makeDirectory($folderPath);
        return $folderPath;
    }
    /**
     * Store a DICOM file or frame into target folder
     */
    public function storeFile(string $folderPath, string $fileName, $fileContent): string
    {
        $path = "{$folderPath}/{$fileName}";
        Storage::disk('public')->put($path, $fileContent);
        return $path;
    }
    /**
     * Delete folder recursively
     */
    public function deleteFolder(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->deleteDirectory($path);
        }
        return false;
    }

    /**
     * Get all files in folder (for viewer)
     */
    public function listFiles(string $path): array
    {
        if (!Storage::disk('public')->exists($path)) {
            return [];
        }
        return Storage::disk('public')->files($path);
    }
    /**
     * Generate public URL for a file (if needed)
     */
    public function getPublicUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }
    // Example:
    // use App\Services\DicomStorageService;
    // $storage = new DicomStorageService();
    // $folder = $storage->createInstanceFolder($patientId, $studyId, $seriesId);
    // $dicomPath = $storage->storeFile($folder, 'dicom.dcm', file_get_contents($request->file('dicom')));
}
