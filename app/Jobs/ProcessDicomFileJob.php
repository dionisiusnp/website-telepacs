<?php

namespace App\Jobs;

use App\Services\DicomIngestService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessDicomFileJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected array $metadata;
    protected string $filePath;
    protected string $source;
    protected ?int $uploadedBy;
    /**
     * Create a new job instance.
     */
    public function __construct(array $metadata, string $filePath, string $source = 'listener', ?int $uploadedBy = null)
    {
        $this->metadata = $metadata;
        $this->filePath = $filePath;
        $this->source = $source;
        $this->uploadedBy = $uploadedBy;
    }

    /**
     * Execute the job.
     */
    public function handle(DicomIngestService $dicomService)
    {
        $dicomService->ingest($this->metadata, $this->filePath, $this->source, $this->uploadedBy);
    }
}
