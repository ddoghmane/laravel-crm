<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Client extends Model
{
    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'entreprise',
    ];

    public function prospect(): HasOne
    {
        return $this->hasOne(Prospect::class);
    }

    public function activites(): HasMany
    {
        return $this->hasMany(Activite::class);
    }
}
