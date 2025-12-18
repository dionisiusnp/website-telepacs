<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Study extends Model
{
    use HasFactory;
    protected $guarded = ['id', 'created_at', 'updated_at'];

   public function patient()
{
    return $this->belongsTo(Patient::class);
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
