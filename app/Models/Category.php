<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    public function mapColor(): string
    {
        $key = Str::slug($this->name);

        return match ($key) {
            'infraestructura-vial' => '#b45309',
            'alumbrado-publico' => '#6d28d9',
            'residuos-y-aseo' => '#15803d',
            'espacio-publico' => '#0369a1',
            'servicios-publicos' => '#be123c',
            'otro' => '#475569',
            default => sprintf('hsl(%d 70%% 36%%)', crc32($key) % 360),
        };
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }
}