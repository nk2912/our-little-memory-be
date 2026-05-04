<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Routine extends Model
{
    protected $fillable = ['created_by', 'place_id', 'title', 'repeat_type', 'day_of_week', 'start_time', 'end_time', 'start_date', 'end_date', 'color', 'is_active'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date', 'is_active' => 'boolean'];
    }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function place() { return $this->belongsTo(Place::class); }
    public function occurrences() { return $this->hasMany(RoutineOccurrence::class); }
}
