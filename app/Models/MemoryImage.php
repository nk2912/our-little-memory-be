<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemoryImage extends Model
{
    protected $fillable = ['memory_id', 'image_path', 'caption', 'is_cover', 'sort_order'];

    protected function casts(): array
    {
        return ['is_cover' => 'boolean', 'sort_order' => 'integer'];
    }

    public function memory() { return $this->belongsTo(Memory::class); }
}
