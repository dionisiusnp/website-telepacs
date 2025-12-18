<?php

namespace App\Services;

use App\Models\Series;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SeriesService

{
    protected Model $model;
    /**
     * Create a new class instance.
     */
    public function __construct(Series $series)
    { 
        $this->model = $series;
    }
    
    public function model()
    {
        return $this->model;
    }

    public function select2($filters = []): Builder
    {
        $data = $this->model->select([
            DB::raw('series.id as id'),
            DB::raw('series.series_description as text'),
        ])->when(count($filters), function ($q) use ($filters) {
                $q->where($filters);
            })->limit(10);
        return $data;
    }

    public function paginate(array $filter = [], int $perPage = 10)
    {
        $search = $filter['search'] ?? null;
        return $this->model
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('series_description', 'LIKE', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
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

    public function update(array $data, Series $series)
    {
        try {
            $series->update($data);
            return $series;
        } catch (\Throwable $th) {
            throw new \ErrorException($th->getMessage());
        }
    }

    public function destroy(Series $series): bool
    {
        try {
            return $series->delete();
        } catch (\Throwable $th) {
            throw new \ErrorException($th->getMessage());
        }
    }
}
