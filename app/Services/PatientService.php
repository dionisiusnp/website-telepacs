<?php

namespace App\Services;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Model;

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

    public function model(): Model
    {
        return $this->model;
    }
}
