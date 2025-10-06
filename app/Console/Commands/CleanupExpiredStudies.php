<?php

namespace App\Console\Commands;

use App\Models\Study;
use App\Services\DicomStorageService;
use Illuminate\Console\Command;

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
            ->where('retention_status', true)
            ->get();

        $storageService = new DicomStorageService();
        $deletedCount = 0;

        foreach ($expiredStudies as $study) {
            $this->info("🧹 Menghapus Study ID {$study->id} ({$study->study_description})");

            foreach ($study->series as $series) {
                foreach ($series->instances as $instance) {
                    // Gunakan service untuk hapus folder instance
                    if ($instance->file_path) {
                        $storageService->deleteFolder($instance->file_path);
                    }

                    $instance->delete();
                }
                $series->delete();
            }

            // Update status study & hapus
            $study->update(['retention_status' => false]);
            $study->delete();

            $deletedCount++;
        }

        $this->info("✅ {$deletedCount} study berhasil dihapus.");
    }
}
