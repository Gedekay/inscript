<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Etudiant extends Model
{
    /** @use HasFactory<\Database\Factories\EtudiantFactory> */
    use HasFactory;
    protected $fillable = [
        'nom',
        'postnom',
        'prenom',
        'date_naissance',
        'nationalite',
        'province_origine',
        'faculte_id'
    ];

    public function faculte(): BelongsTo
    {
        return $this->belongsTo(Faculte::class);
    }
}
