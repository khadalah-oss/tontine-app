<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tontine extends Model
{
    protected $fillable = ['nom', 'montant_cotisation', 'frequence', 'date_debut'];

    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }

    public function tours()
    {
        return $this->hasMany(Tour::class);
    }
}
