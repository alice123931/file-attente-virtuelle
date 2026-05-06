<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileAttente extends Model
{
    protected $table = 'files_attente';

    protected $fillable = [
        'nom', 'service', 'temps_moyen', 'active'
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function nbEnAttente()
    {
        return $this->tickets()
                    ->where('statut', 'en_attente')
                    ->count();
    }
}