<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'user_id', 'file_attente_id',
        'numero_position', 'statut', 'qr_code'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fileAttente()
    {
        return $this->belongsTo(FileAttente::class);
    }
}