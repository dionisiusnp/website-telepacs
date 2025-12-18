<?php

namespace App\Http\Controllers;



use App\Models\Series;

use App\Models\Patient;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Services\SeriesService;
use Yajra\DataTables\Facades\DataTables;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\Constraint\Operator;
use Pest\Support\View;



class SeriesController extends Controller
{
    public $seriesService;

     public function __construct(SeriesService $seriesService)
     {
         $this->seriesService = $seriesService;
     }

    public function index(Request $request)
    {
     if ($request->ajax()){
        $query = Series::select(['id','series_number',
        'modality',
        'series_description',
        'body_part_examined',
        'instance_count',
        'is_multiframe',
        'series_date',
        'created_at'])
        ->orderBy('series_number');
        return DataTables::of($query)
        ->editColumn('created_at', function ($series) {
            return $series->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i');
        })
     ->make(true);

    }
    return view('series.index');
    }

    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $series = $this->seriesService->store($request->toArray());
            return response()->json([
                'success'=> true,
                'message'=> 'Data Berhasil dibuat',
                'data' => $series,
            ]);
        }
        catch (\Throwable $th) {
            return response()->json( [
                'error' => true,
                'message'=> $th->getMessage(),
            ]);
    }
}

    /**
     * Display the specified resource.
     */
    public function show(Series $series)
    {
        return view('series.show', compact('series'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Series $series)
    {
        return view('series._edit', compact('series'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Series $series)
    {
        try {
            $series = $this->seriesService->update($request->toArray(), $series);
            return response()->json([
            'success'=> true,
            'message'=> 'Data berhasil diubah',
            'data'=> $series,
        ]);
    } catch (\Throwable $th) {
        return response()->json( [
            'error'=> true,
            'message'=> $th->getMessage(),
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Series $series)
    {
        try{
            $this->seriesService->delete($series);
            return response()->json([
                'success'=> true,
                'message'=> 'Data berhasil dihapus',
                ]);
        } catch (\Throwable $th) {
            return response()->json( [
                'error'=> true,
                'message'=> $th->getMessage(),
                ]);
    }
}
}
