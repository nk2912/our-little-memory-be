<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name', 'color'];

    public function memories() { return $this->belongsToMany(Memory::class, 'memory_tags')->withTimestamps(); }
}
