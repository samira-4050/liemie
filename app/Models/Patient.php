<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
     protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'adresse',
        'email'
    ];

    public function visites()
    {
    return $this->hasMany(Visite::class);
    }

}
