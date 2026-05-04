<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemoryShare extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['memory_id', 'shared_with'];

    public function memory() { return $this->belongsTo(Memory::class); }
    public function sharedUser() { return $this->belongsTo(User::class, 'shared_with'); }
}
