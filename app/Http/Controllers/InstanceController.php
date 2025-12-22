<?php

namespace App\Http\Controllers;

use App\Models\Instance;
use Illuminate\Http\Request;

class InstanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Jika diakses dari Series detail (filter berdasarkan series_id)
        $seriesId = $request->get('series_id');

        $instances = Instance::query()
            ->when($seriesId, fn($q) => $q->where('series_id', $seriesId))
            ->orderBy('instance_number')
            ->paginate(10);

        $totalInstances = Instance::count();
        $convertedCount = Instance::where('converted', true)->count();

        return view('instances.index', compact('instances', 'totalInstances', 'convertedCount'));
    }

    /**
     * Display the specified instance (detail).
     */
    public function show(Instance $instance)
    {
        return view('instances.show', compact('instance'));
    }

    /**
     * Remove the specified instance from storage.
     */
    public function destroy(Instance $instance)
    {
        try {
            $instance->delete();

            return response()->json([
                'success' => true,
                'message' => 'Instance berhasil dihapus'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage()
            ]);
        }
    }
}
