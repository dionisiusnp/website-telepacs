<?php

namespace App\Http\Controllers;



use App\Models\Series;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\SeriesService;
use Yajra\DataTables\Facades\DataTables;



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
            $query = Series::select(['id', 'series_number', 'modality', 'series_description', 'body_part_examined', 'instance_count', 'is_multiframe', 'series_date', 'created_at'])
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
     * Display the specified resource.
     */
    public function show(Series $series)
    {
        $series->load('study.patient.user', 'instances');
        return view('series.show', compact('series'));
    }
}
