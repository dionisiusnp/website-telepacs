<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Series;
use Illuminate\Http\Request;

class SeriesController extends Controller
{
    public function index(Request $request)
    {
        $series = Series::whereHas('study.patient', function ($query) {
            $query->where('user_id', auth('api')->id());
        })
        ->with(['study:id,study_description'])
        ->orderBy('series_number')
        ->paginate(20);

        return response()->json($series);
    }

    public function show(Series $series)
    {
        if ($series->study->patient->user_id !== auth('api')->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $series->load(['study.patient.user:id,name', 'instances']);
        return response()->json($series);
    }
}