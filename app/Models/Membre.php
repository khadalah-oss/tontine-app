<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Membre extends Model
{
    use Notifiable;

    protected $fillable = ['nom', 'prenom', 'telephone', 'email'];

    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }

    public function tours()
    {
        return $this->hasMany(Tour::class);
    }
}
