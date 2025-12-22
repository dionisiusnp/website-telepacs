<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Instance;
use Illuminate\Http\Request;

class InstanceController extends Controller
{
    public function index(Request $request)
    {
        $instances = Instance::whereHas('series.study.patient', function ($query) {
            $query->where('user_id', auth('api')->id());
        })
        ->with(['series:id,series_number,series_description'])
        ->orderBy('instance_number')
        ->paginate(20);

        return response()->json($instances);
    }

    public function show(Instance $instance)
    {
        if ($instance->series->study->patient->user_id !== auth('api')->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $instance->load(['series.study.patient.user:id,name']);
        return response()->json($instance);
    }
}