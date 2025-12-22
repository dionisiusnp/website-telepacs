<?php

namespace App\Http\Controllers;

use App\Models\Instance;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class InstanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()){
            $query = Instance::select(['id', 'series_number', 'modality', 'series_description', 'body_part_examined', 'instance_count', 'is_multiframe', 'series_date', 'created_at'])
            ->orderBy('series_number');
            return DataTables::of($query)
                ->editColumn('created_at', function ($instance) {
                    return $instance->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i');
                })
                ->make(true);
        }
        return view('instances.index');
    }

    /**
     * Display the specified instance (detail).
     */
    public function show(Instance $instance)
    {
        return view('instances.show', compact('instance'));
    }
}
