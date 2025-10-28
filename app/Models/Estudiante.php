<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Model,SoftDeletes};

class Estudiante extends Model
{
    use SoftDeletes;

    protected $guarded = [];
}
