<?php
// Le modèle 'Infirmiere' se trouve dans le namespace App\Models.
namespace App\Models;

// On importe la classe Model d'Eloquent, qui permet d'interagir avec la base de données.
use Illuminate\Database\Eloquent\Model;

// On déclare la classe 'Infirmiere' qui hérite de la classe Model d'Eloquent.
class Infirmiere extends Model
{
    // On précise quels champs peuvent être remplis en masse, lorsque on utilise Infirmiere::create([...]) ou $model->update([...]).
    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'adresse',
        'email',
        'specialite',
        'user_id',  // ← AJOUTE CETTE LIGNE
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation : une infirmière a plusieurs spécialités
    public function specialites()
    {
        return $this->belongsToMany(Specialite::class, 'infirmiere_specialite');
    }

    // Relation : une infirmière a plusieurs visites
    public function visites()
    {
        return $this->hasMany(Visite::class);
    }

    public function indisponibilites()
{
    return $this->hasMany(Indisponibilite::class);
}
}