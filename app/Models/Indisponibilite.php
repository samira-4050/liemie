<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Indisponibilite extends Model
{
    protected $fillable = [
        'infirmiere_id',
        'type',
        'motif',
        'date_debut',
        'date_fin',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function infirmiere()
    {
        return $this->belongsTo(Infirmiere::class);
    }

}