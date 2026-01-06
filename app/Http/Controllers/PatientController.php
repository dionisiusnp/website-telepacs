<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Services\DicomIngestService;
use App\Services\PatientService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Yajra\DataTables\Facades\DataTables;
use ZipArchive;

class PatientController extends Controller
{

    public $patientService;

    public function __construct(PatientService $patientService)
    {
        $this->patientService = $patientService;
    }

    public function create()
    {
        return view('patients._create');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Patient::select(['id', 'patient_id', 'name_dicom', 'gender', 'birth_date', 'fhir_patient_id', 'created_at'])
                ->orderByDesc('created_at');
            return DataTables::of($query)
                ->editColumn('created_at', function ($patient) {
                    return $patient->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i');
                })
                ->make(true);
        }
        return view('patients.index');
    }
    public function store(Request $request)
    {
        // Validate ZIP file upload
        $request->validate([
            'zip_file' => 'required|file|mimes:zip|max:102400', // 100MB max
        ]);

        $zipFile = $request->file('zip_file');
        $tempDir = storage_path('app/temp/' . uniqid('dicom_upload_'));
        $results = [
            'processed' => 0,
            'successful' => 0,
            'errors' => [],
        ];

        try {
            // Create temp directory
            if (!file_exists($tempDir)) {
                mkdir($tempDir, 0755, true);
            }

            // Extract ZIP
            $zip = new ZipArchive();
            if ($zip->open($zipFile->getRealPath()) !== true) {
                throw new \Exception('Failed to open ZIP file');
            }

            $extractedFiles = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $fileName = $zip->getNameIndex($i);
                // Skip directories and non-files
                if (substr($fileName, -1) !== '/' && !is_dir($tempDir . '/' . $fileName)) {
                    $extractedFiles[] = $fileName;
                }
            }

            $zip->extractTo($tempDir);
            $zip->close();

            // Process each extracted file
            $dicomIngestService = app(DicomIngestService::class);

            foreach ($extractedFiles as $fileName) {
                $filePath = $tempDir . '/' . $fileName;
                $results['processed']++;

                try {
                    // Check if file is DICOM by trying to extract metadata
                    $metadata = $this->extractDicomMetadata($filePath);

                    if (isset($metadata['error'])) {
                        $results['errors'][] = "File {$fileName}: Not a valid DICOM file - " . $metadata['error'];
                        continue;
                    }

                    // Ingest DICOM file
                    $ingestResult = $dicomIngestService->ingest(
                        $metadata,
                        $filePath,
                        'upload',
                        auth()->id()
                    );

                    if ($ingestResult['status'] === 'success') {
                        $results['successful']++;
                    } else {
                        $results['errors'][] = "File {$fileName}: " . ($ingestResult['message'] ?? 'Unknown error');
                    }

                } catch (\Throwable $e) {
                    $results['errors'][] = "File {$fileName}: " . $e->getMessage();
                    Log::error("DICOM processing failed for {$fileName}", ['error' => $e->getMessage()]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Processed {$results['processed']} files, {$results['successful']} successful",
                'data' => $results,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage(),
            ]);
        } finally {
            // Cleanup temp directory
            if (file_exists($tempDir)) {
                $this->deleteDirectory($tempDir);
            }
        }
    }

    /**
     * Extract DICOM metadata using Python script
     */
    private function extractDicomMetadata(string $filePath): array
    {
        $script = base_path('scripts/extract_dicom_metadata.py');

        if (!file_exists($script)) {
            throw new \RuntimeException("Metadata extraction script not found: {$script}");
        }

        $process = new Process(['python3', $script, $filePath]);
        $process->setTimeout(30);
        $process->run();

        if (!$process->isSuccessful()) {
            return ['error' => 'Failed to extract metadata: ' . $process->getErrorOutput()];
        }

        $metadata = json_decode($process->getOutput(), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['error' => 'Invalid metadata JSON'];
        }

        return $metadata;
    }

    /**
     * Recursively delete directory
     */
    private function deleteDirectory(string $dir): void
    {
        if (!file_exists($dir)) {
            return;
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            if (is_dir($path)) {
                $this->deleteDirectory($path);
            } else {
                unlink($path);
            }
        }
        rmdir($dir);
    }

    public function show(Patient $patient)
    {
        //
    }

    public function edit(Patient $patient)
    {
        return view('patients._edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        // Only allow updating user_id field
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
        ]);

        try {
            // Ensure user_id is not admin (id != 1)
            $userId = $request->input('user_id');
            if ($userId == 1) {
                return response()->json([
                    'error' => true,
                    'message' => 'Cannot assign patient to admin user',
                ]);
            }

            $patient->update(['user_id' => $userId]);

            return response()->json([
                'success' => true,
                'message' => 'Patient assignment updated successfully',
                'data' => $patient,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage(),
            ]);
        }
    }

    public function destroy(Patient $patient)
    {
        try {
            $this->patientService->destroy($patient);
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage(),
            ]);
        }
    }


}