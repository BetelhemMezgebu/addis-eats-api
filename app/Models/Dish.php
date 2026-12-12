<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Dish extends Model
{
    use HasFactory;
    //  use SoftDeletes;   // plus $table->softDeletes() in a migration
    protected $table = 'dishes';

    protected $fillable = [
        'name',
        'restaurant',
        'price',
        'is_fasting',
        'area',
    ];

    protected function casts(): array
    {
        return [
            'is_fasting' => 'boolean',
            'price' => 'integer',
        ];
    }
    public function restaurant()
{
    return $this->belongsTo(Restaurant::class);
}
public function scopeInArea($query, ?string $area)
{
    return $query->when($area, fn ($q) =>
        $q->where('area', $area));
}
public function scopeUnder($query, ?int $santim)
{
    return $query->when($santim, fn ($q) =>
        $q->where('price', '<=', $santim));
}
public function scopeFasting($query, bool $only)
{
    return $query->when($only, fn ($q) =>
        $q->where('is_fasting', true));
}
}