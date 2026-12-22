<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompagnieAerienne extends Model
{
    use HasFactory;

    protected $table = 'compagnie_aeriennes';

    protected $fillable = [
        'Nom',
        'description',
    ];

    public function vols()
    {
        return $this->hasMany(Vol::class, 'compagnie_id');
    }
}
