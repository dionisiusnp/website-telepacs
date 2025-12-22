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
            $query = Instance::select(['id', 'sop_instance_uid', 'instance_number', 'series_id', 'created_at'])
            ->with('series')
            ->orderBy('instance_number');
            return DataTables::of($query)
                ->addColumn('series_number', function ($instance) {
                    return $instance->series->series_number ?? '';
                })
                ->editColumn('created_at', function ($instance) {
                    return $instance->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i');
                })
                ->make(true);
        }
        return view('instances.index', ['dataUrl' => route('instances.index')]);
    }

    /**
     * Display the specified instance (detail).
     */
    public function show(Instance $instance)
    {
        return view('instances.show', compact('instance'));
    }
}
