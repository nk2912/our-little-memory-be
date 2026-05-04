<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutineOccurrence extends Model
{
    protected $fillable = ['routine_id', 'occurrence_date', 'status', 'note'];

    protected function casts(): array
    {
        return ['occurrence_date' => 'date'];
    }

    public function routine() { return $this->belongsTo(Routine::class); }
}
