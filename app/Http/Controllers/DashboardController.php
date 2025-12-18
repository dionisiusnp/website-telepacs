<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Study;
use App\Models\Series;
use App\Models\Instance;
use App\Models\UserActivity; // jika punya log aktivitas
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index(Request $request)
{
    $patients = Patient::count();
    $studies = Study::count();
    $series = Series::count();
    $instances = Instance::count();

    $activities = new \Illuminate\Pagination\LengthAwarePaginator(
        collect([]),
        0,
        10,
        1,
        ['path' => request()->url()]
    );

    return view('dashboard', compact('patients', 'studies', 'series', 'instances', 'activities'));
}

}
