<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Study extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id', 'created_at', 'updated_at', 'deleted_at'];

   public function patient()
{
    return $this->belongsTo(Patient::class, 'patient_id');
}

public function uploadedBy()
{
    return $this->belongsTo(User::class, 'uploaded_by');
}

public function series()
{
    return $this->hasMany(Series::class);
}

}
