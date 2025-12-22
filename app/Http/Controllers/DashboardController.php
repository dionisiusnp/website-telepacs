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
    public function index()
    {
        return view('dashboard');
    }
}
