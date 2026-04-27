<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soin extends Model
{
    protected $fillable = [
        'libelle',
        'type_soin',
        'description'
    ];
}
