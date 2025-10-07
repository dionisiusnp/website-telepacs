<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = User::select(['id', 'name', 'phone', 'email', 'is_active', 'created_at'])
            ->orderByDesc('is_active')        
            ->orderBy('name');
            return DataTables::of($query)
                ->editColumn('created_at', function ($user) {
                    return $user->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i');
                })
            ->make(true);
        }
        $active = User::where('is_active',true)->count();
        $inActive = User::where('is_active',false)->count();
        return view('users.index', compact('active','inActive'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users._form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $user = $this->userService->store($request->toArray());
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dibuat',
                'data'    => $user,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage(),
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $users)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $users)
    {
        return view('users._form', compact('users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        try {
            $user = $this->userService->update($request->toArray(), $user);
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diubah',
                'data'    => $user,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage(),
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            $this->userService->destroy($user);
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage(),
            ]);
        }
    }

    public function toggleStatus(User $user)
    {
        try {
            $this->userService->isActive($user);
            return redirect()->route('users.index');
        } catch (\Throwable $th) {
            return response()->json([
                'error' => true,
                'message' => $th->getMessage(),
            ]);
        }
    }
}
