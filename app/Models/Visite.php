<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visite extends Model
{
        protected $fillable = [
        'patient_id',
        'infirmiere_id',
        'date_visite',
        'heure_visite',
        'duree',
        'commentaire'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function infirmiere()
    {
        return $this->belongsTo(Infirmiere::class);
    }

}
