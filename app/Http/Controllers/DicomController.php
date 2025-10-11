<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessDicomFileJob;
use Illuminate\Http\Request;

class DicomController extends Controller
{
    /**
     * Endpoint untuk menerima DICOM dari listener atau manual upload
     * POST /api/dicom/ingest
     *
     * Body:
     *  - metadata (JSON string)
     *  - file (multipart file)
     *  - source (optional, default: listener)
     */
    public function ingest(Request $request)
    {
        $request->validate([
            'metadata' => ['required'],
            'file' => ['required', 'file'],
            'source' => ['nullable', 'string'],
        ]);

        // 1️⃣ Simpan file sementara ke storage/app/tmp
        $tmpPath = $request->file('file')->store('tmp', 'local');

        // 2️⃣ Decode metadata JSON
        $metadata = json_decode($request->input('metadata'), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid metadata JSON format',
            ], 400);
        }

        // 3️⃣ Tentukan sumber (listener/manual)
        $source = $request->input('source', 'listener');

        // 4️⃣ Kirim ke Job Queue
        ProcessDicomFileJob::dispatch($metadata, storage_path("app/{$tmpPath}"), $source, auth()->id() ?? null);

        return response()->json([
            'status' => 'queued',
            'message' => 'DICOM file received and queued for processing',
            'tmp_file' => $tmpPath,
        ]);
    }
}
