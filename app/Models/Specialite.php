<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialite extends Model
{
    protected $fillable = ['nom', 'description'];

    public function infirmieres()
    {
        return $this->belongsToMany(Infirmiere::class, 'infirmiere_specialite');
    }
}
