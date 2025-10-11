<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class DicomConversionService
{
    public function convertToJpeg2000(string $dicomPath, string $outputFolder): array
    {
        if (!file_exists($dicomPath)) {
            throw new \RuntimeException("File DICOM tidak ditemukan: {$dicomPath}");
        }

        $script = base_path('scripts/convert_dicom_to_jpeg2000.py');
        if (!file_exists($script)) {
            throw new \RuntimeException("Script konversi tidak ditemukan: {$script}");
        }

        $compression = (int) (DB::table('settings')->where('key', 'dicom_compression_rate')->value('current_value') ?? 100);
        Storage::disk('public')->makeDirectory($outputFolder);

        $process = new Process(['python3', $script, $dicomPath, $outputFolder, (string) $compression]);
        $process->setTimeout(300); // ⏰ naik dari 120 → 300 detik
        $process->run();

        if (!$process->isSuccessful()) {
            Log::error('Konversi DICOM gagal', ['error' => $process->getErrorOutput()]);
            throw new \RuntimeException('Konversi DICOM gagal: ' . $process->getErrorOutput());
        }

        $result = json_decode($process->getOutput(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('Output konversi tidak valid (JSON decode gagal)');
        }

        Log::info('Konversi DICOM berhasil', ['path' => $dicomPath, 'output' => $result]);
        return $result;
    }
}
