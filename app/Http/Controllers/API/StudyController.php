<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Study;
use Illuminate\Http\Request;

class StudyController extends Controller
{
    public function index(Request $request)
    {
        $studies = Study::whereHas('patient', function ($query) {
            $query->where('user_id', auth('api')->id());
        })
        ->with(['patient.user:id,name', 'uploadedBy:id,name'])
        ->orderByDesc('created_at')
        ->paginate(20);

        return response()->json($studies);
    }

    public function show(Study $study)
    {
        if ($study->patient->user_id !== auth('api')->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $study->load(['patient.user:id,name', 'uploadedBy:id,name', 'series']);
        return response()->json($study);
    }
}