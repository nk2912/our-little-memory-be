<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    protected $fillable = ['created_by', 'name', 'address', 'image_path', 'latitude', 'longitude'];

    protected function casts(): array
    {
        return ['latitude' => 'decimal:7', 'longitude' => 'decimal:7'];
    }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function routines() { return $this->hasMany(Routine::class); }
    public function memories() { return $this->hasMany(Memory::class); }
}
