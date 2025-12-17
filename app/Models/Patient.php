<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id',
'created_at', 
     'updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function studies()
    {
        return $this->hasMany(Study::class);
    }
}
