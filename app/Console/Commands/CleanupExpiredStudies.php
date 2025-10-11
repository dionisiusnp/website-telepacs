<?php

namespace App\Console\Commands;

use App\Models\Study;
use App\Services\DicomStorageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CleanupExpiredStudies extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dicom:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hapus study yang sudah melewati masa simpan';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredStudies = Study::where('retention_until', '<', now())
            ->where('retention_status', 'active')
            ->get();

        $storageService = new DicomStorageService();
        $deletedCount = 0;

        foreach ($expiredStudies as $study) {
            $this->info("🧹 Menghapus Study ID {$study->id} ({$study->study_description})");

            $studyFolder = "dicom/patient_{$study->patient_id}/study_{$study->id}";

            if (str_contains($studyFolder, 'dicom/patient_')) {
                if ($storageService->deleteFolder($studyFolder)) {
                    $this->info("🗑️ Folder study dihapus: {$studyFolder}");
                } else {
                    $this->warn("⚠️ Gagal menghapus folder: {$studyFolder}");
                }
            }

            foreach ($study->series as $series) {
                foreach ($series->instances as $instance) {
                    $instance->delete();
                }
                $series->delete();
            }

            $study->update(['retention_status' => 'expired']);
            $study->delete();

            $deletedCount++;
        }

        $this->info("✅ {$deletedCount} study berhasil dihapus.");
        Log::info('CleanupExpiredStudies executed', ['deleted_count' => $deletedCount]);
    }
}
