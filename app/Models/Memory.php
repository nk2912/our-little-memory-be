<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memory extends Model
{
    protected $fillable = ['created_by', 'place_id', 'title', 'description', 'memory_date', 'mood', 'is_favorite'];

    protected function casts(): array
    {
        return ['memory_date' => 'date', 'is_favorite' => 'boolean'];
    }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function place() { return $this->belongsTo(Place::class); }
    public function images() { return $this->hasMany(MemoryImage::class)->orderBy('sort_order'); }
    public function tags() { return $this->belongsToMany(Tag::class, 'memory_tags')->withTimestamps(); }
    public function shares() { return $this->hasMany(MemoryShare::class); }
}
