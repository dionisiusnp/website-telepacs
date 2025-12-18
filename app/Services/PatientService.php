<?php

namespace App\Services;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PatientService

{
    protected Model $model;
    /**
     * Create a new class instance.
     */
    public function __construct(Patient $patient)
    {
        $this->model = $patient;
    }
    
    public function model()
    {
        return $this->model;
    }

    public function select2($filters = []): Builder
    {
        $data = $this->model
            ->select([
                DB::raw('patients.id as id'),
                DB::raw('users.name as text'),
            ])
            ->join('users', 'users.id', '=', 'patients.user_id')
            ->where('users.is_active', true)
            ->when(!empty($filters), function ($q) use ($filters) {
                $q->where($filters);
            })
            ->limit(10);

        return $data;
    }

    public function paginate(array $filter = [], int $perPage = 10)
    {
        $search = $filter['search'] ?? null;
        $isActive = $filter['is_active'] ?? true;

        return $this->model
            ->select([
                'patients.*',
                'users.name',
                'users.phone', 
                'users.is_active',
            ])
            ->join('users', 'users.id', '=', 'patients.user_id')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('users.name', 'LIKE', "%{$search}%")
                    ->orWhere('users.phone', 'LIKE', "%{$search}%");
                });
            })
            ->when(!is_null($isActive), fn($query) => $query->where('users.is_active', $isActive))
            ->orderByDesc('users.is_active')
            ->orderBy('users.name')
            ->paginate($perPage);
    }

    public function store(array $data)
    {
        try {
            return $this->model->create($data);
        } catch (\Throwable $th) {
            throw new \ErrorException($th->getMessage());
        }
    }

    public function show(int $id)
    {
        return $this->model->find($id);
    }

    public function update(array $data, Patient $patient)
    {
        try {
            $patient->update($data);
            return $patient;
        } catch (\Throwable $th) {
            throw new \ErrorException($th->getMessage());
        }
    }

    public function destroy(Patient $patient): bool
    {
        try {
            return $patient->delete();
        } catch (\Throwable $th) {
            throw new \ErrorException($th->getMessage());
        }
    }
}
