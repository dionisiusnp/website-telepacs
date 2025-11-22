<?php

namespace App\Services;

use App\Enum\GroupSettingEnum;
use App\Models\Settings;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SettingService
{
    protected Model $model;

    /**
     * Create a new class instance.
     */
    public function __construct(Settings $settings)
    {
        $this->model = $settings;
    }

    public function model()
    {
        return $this->model;
    }

    public function paginate(array $filter = [], int $perPage = 10)
    {
        $search = $filter['search'] ?? null;
        $group = $filter['group'] ?? null;

        return $this->model
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('key', 'LIKE', "%{$search}%")
                        ->orWhere('name', 'LIKE', "%{$search}%")
                        ->orWhere('description', 'LIKE', "%{$search}%");
                });
            })
            ->when($group, fn($query) => $query->where('group', $group))
            ->orderBy('group')
            ->orderBy('sequence')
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

    public function update(array $data, Settings $settings)
    {
        try {
            $settings->update($data);
            return $settings;
        } catch (\Throwable $th) {
            throw new \ErrorException($th->getMessage());
        }
    }

    public function destroy(Settings $settings): bool
    {
        try {
            return $settings->delete();
        } catch (\Throwable $th) {
            throw new \ErrorException($th->getMessage());
        }
    }

    public function getByGroup(GroupSettingEnum|string $group)
    {
        // Force fresh query to avoid cache issues
        return $this->model->select('*')
                   ->where('group', $group)
                   ->orderBy('sequence')
                   ->get();
    }

    public function updateBatch(array $data)
    {
        try {
            \DB::beginTransaction();
            
            foreach ($data as $key => $value) {
                $result = $this->model->where('key', $key)->update(['current_value' => $value]);
                \Log::info("Updated {$key} to {$value}, result: {$result}");
            }
            
            \DB::commit();
            \Log::info('Transaction committed successfully');
            return true;
        } catch (\Throwable $th) {
            \DB::rollBack();
            \Log::error('Transaction rolled back: ' . $th->getMessage());
            throw new \ErrorException($th->getMessage());
        }
    }
}
