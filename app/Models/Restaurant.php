<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Dish;

class Restaurant extends Model
{
    public function dishes():HasMany
    { 
        return $this->hasMany(Dish::class);
    }
}