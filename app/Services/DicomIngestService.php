<?php

namespace App\Services;

use App\Models\Instance;
use App\Models\Patient;
use App\Models\Series;
use App\Models\Study;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DicomIngestService
{
    protected DicomStorageService $storage;
    protected DicomConversionService $converter;

    public function __construct(DicomStorageService $storage, DicomConversionService $converter)
    {
        $this->storage = $storage;
        $this->converter = $converter;
    }

    /**
     * Proses dan simpan DICOM dari listener atau upload manual
     */
    public function ingest(array $metadata, string $dicomPath, string $source = 'listener', ?int $uploadedBy = null): array
    {
        DB::beginTransaction();

        try {
            // 1️⃣ CARI atau BUAT user/patient
            $patient = $this->resolvePatient($metadata);

            // 2️⃣ Simpan STUDY
            $study = Study::updateOrCreate(
                ['study_instance_uid' => $metadata['StudyInstanceUID']],
                [
                    'patient_id'       => $patient->id,
                    'accession_number' => $metadata['AccessionNumber'] ?? null,
                    'study_description'=> $metadata['StudyDescription'] ?? null,
                    'modality'         => $metadata['Modality'] ?? null,
                    'study_date'       => $this->normalizeDate($metadata['StudyDate'] ?? null),
                    'study_time'       => $this->normalizeTime($metadata['StudyTime'] ?? null),
                    'source'           => $source,
                    'uploaded_by'      => $uploadedBy,
                ]
            );

            // 3️⃣ Simpan SERIES
            $series = Series::updateOrCreate(
                ['series_instance_uid' => $metadata['SeriesInstanceUID']],
                [
                    'study_id'  => $study->id,
                    'series_number' => $metadata['SeriesNumber'] ?? null,
                    'series_description' => $metadata['SeriesDescription'] ?? null,
                    'modality'  => $metadata['Modality'] ?? null,
                    'body_part_examined' => $metadata['BodyPartExamined'] ?? null,
                ]
            );

            // 4️⃣ Simpan INSTANCE dan FILE
            $folderPath = $this->storage->createInstanceFolder($patient->id, $study->id, $series->id);
            $fileName = basename($dicomPath);
            $storedPath = $this->storage->storeFile($folderPath, $fileName, file_get_contents($dicomPath));

            $instance = Instance::updateOrCreate(
                ['sop_instance_uid' => $metadata['SOPInstanceUID']],
                [
                    'series_id' => $series->id,
                    'instance_number' => $metadata['InstanceNumber'] ?? null,
                    'file_path' => $storedPath,
                    'is_folder' => false,
                    'metadata' => json_encode($metadata),
                ]
            );

            // 5️⃣ Konversi ke JPEG2000
            $convertResult = $this->converter->convertToJpeg2000($dicomPath, $folderPath);
            $instance->update([
                'converted' => true,
                'converted_path' => $convertResult['output_path'] ?? $folderPath,
                'compression_ratio' => $convertResult['compression'] ?? null,
            ]);

            DB::commit();

            return [
                'status' => 'success',
                'patient_id' => $patient->id,
                'study_id' => $study->id,
                'series_id' => $series->id,
                'instance_id' => $instance->id,
                'converted_path' => $instance->converted_path,
            ];

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("DICOM ingest failed: " . $e->getMessage());
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Resolve patient (match user by PatientID/email/phone)
     */
    protected function resolvePatient(array $metadata): Patient
    {
        $patientId = $metadata['PatientID'] ?? Str::uuid()->toString();
        $user = User::where('email', $patientId)
            ->orWhere('phone', $patientId)
            ->first();

        return Patient::updateOrCreate(
            ['patient_id' => $patientId],
            [
                'user_id'    => $user?->id,
                'name_dicom' => $metadata['PatientName'] ?? 'Unknown',
                'birth_date' => $this->normalizeDate($metadata['PatientBirthDate'] ?? null),
                'gender'     => $metadata['PatientSex'] ?? null,
            ]
        );
    }

    private function normalizeDate(?string $date): ?string
    {
        if (!$date) return null;
        try {
            return Carbon::createFromFormat('Ymd', $date)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function normalizeTime(?string $time): ?string
    {
        if (!$time) return null;
        try {
            $t = str_pad($time, 6, '0', STR_PAD_RIGHT);
            return substr($t, 0, 2) . ':' . substr($t, 2, 2) . ':' . substr($t, 4, 2);
        } catch (\Exception $e) {
            return null;
        }
    }
}
