<?php

namespace App\Http\Controllers;

use App\Models\Study;
use App\Services\StudyService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class StudyController extends Controller
{
    public $studyService;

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
            $query = Study::select(['id', 'patient_id', 'study_instance_uid', 'study_description', 'modality', 'study_date', 'source', 'uploaded_by', 'retention_status', 'created_at'])
            ->with(['patient.user:id,name', 'uploadedBy:id,name'])
            ->orderByDesc('created_at');
            return DataTables::of($query)
                    ->editColumn('created_at', function ($study) {
                        return $study->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i');
                    })
                    ->make(true);
        }
        return view('studies.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Study $study)
    {
        $study->load('patient.user', 'uploadedBy', 'series');

        return view('studies.detail', compact('study'));
    }
}
