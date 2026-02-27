<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Faculte extends Model
{
    /** @use HasFactory<\Database\Factories\FaculteFactory> */
    use HasFactory;
     protected $fillable = [
        'nom'
    ];

    public function etudiants() : HasMany
    {
        return $this->hasMany(Etudiant::class);
    }
}
