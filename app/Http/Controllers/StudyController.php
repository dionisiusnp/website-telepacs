<?php

namespace App\Http\Controllers;

use App\Models\Study;
use App\Services\StudyService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class StudyController extends Controller
{
    protected $studyService;

    public function __construct(StudyService $studyService)
    {
        $this->studyService = $studyService;
    }

    /**
     * Display a listing of the resource.
     */
  public function index(Request $request)
{
    // Kalau request AJAX (untuk DataTables), tetap jalankan logika lama
    if ($request->ajax()) {
        $query = \App\Models\Study::select([
            'id',
            'patient_id',
            'study_instance_uid',
            'study_description',
            'modality',
            'study_date',
            'source',
            'uploaded_by',
            'retention_status',
            'created_at'
        ])
        ->with(['patient:id,name', 'uploadedBy:id,name'])
        ->orderByDesc('created_at');

        return \Yajra\DataTables\Facades\DataTables::of($query)->make(true);
    }

    // 🧠 Ini yang penting: ambil data studies dan kirim ke view
    $studies = \App\Models\Study::with('uploadedBy')
        ->orderByDesc('created_at')
        ->paginate(10);

    $totalStudies = \App\Models\Study::count();
    $activeStudies = \App\Models\Study::where('retention_status', 'active')->count();

    return view('studies.index', compact('studies', 'totalStudies', 'activeStudies'));
}


    /**
     * Store a newly created study in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'study_instance_uid' => 'required|unique:studies,study_instance_uid',
                'study_description' => 'nullable|string',
                'modality' => 'nullable|string|max:10',
                'study_date' => 'nullable|date',
                'source' => 'nullable|string',
                'uploaded_by' => 'nullable|exists:users,id',
                'retention_status' => 'nullable|string|in:active,archived,expired',
            ]);

            $study = $this->studyService->store($data);

            return response()->json([
                'success' => true,
                'message' => 'Data Study berhasil dibuat',
                'data' => $study,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage(),
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Study $study)
    {
        $study->load('patient', 'uploadedBy', 'series');

        return view('studies.detail', compact('study'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Study $study)
    {
        try {
            $data = $request->validate([
                'study_description' => 'nullable|string',
                'modality' => 'nullable|string|max:10',
                'study_date' => 'nullable|date',
                'retention_status' => 'nullable|string|in:active,archived,expired',
            ]);

            $study = $this->studyService->update($data, $study);

            return response()->json([
                'success' => true,
                'message' => 'Data Study berhasil diubah',
                'data' => $study,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage(),
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Study $study)
    {
        try {
            $this->studyService->destroy($study);
            return response()->json([
                'success' => true,
                'message' => 'Data Study berhasil dihapus',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage(),
            ]);
        }
    }
}
