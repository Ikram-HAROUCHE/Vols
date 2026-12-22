<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vol extends Model
{
    use HasFactory;

    protected $table = 'vols';

    protected $fillable = [
        'NumeroVol',
        'Destination',
        'compagnie_id',
    ];

    public function compagnie()
    {
        return $this->belongsTo(CompagnieAerienne::class, 'compagnie_id');
    }
}
