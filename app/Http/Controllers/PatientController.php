<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Http\Requests\PatientRequest;
use App\Http\Requests\PatientUpdateRequest;
use App\Http\Resources\PatientResource;
use App\Services\PatientService;
use Illuminate\Http\Request;
use Pest\Support\View;
use PHPUnit\Framework\Constraint\Operator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class PatientController extends Controller
{

    public $patientService;

    public function __construct(PatientService $patientService)
    {
        $this->patientService = $patientService;
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Patient::select(['id', 'patient_id', 'name_dicom', 'gender', 'birth_date', 'fhir_patient_id', 'created_at'])
                ->orderBy('name_dicom');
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
        try {
            $patient = $this->patientService->store($request->toArray());
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dibuat',
                'data'    => $patient,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage(),
            ]);
        }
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
        try {
            $patient = $this->patientService->update($request->toArray(), $patient);
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diubah',
                'data'    => $patient,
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