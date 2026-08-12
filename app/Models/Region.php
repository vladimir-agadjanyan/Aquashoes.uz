<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
    ];

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(RegionTranslation::class);
    }
}
