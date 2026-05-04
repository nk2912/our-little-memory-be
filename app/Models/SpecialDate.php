<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialDate extends Model
{
    protected $fillable = ['created_by', 'title', 'description', 'special_date', 'type', 'remind_before_days'];

    protected function casts(): array
    {
        return ['special_date' => 'date', 'remind_before_days' => 'integer'];
    }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function notifications() { return $this->hasMany(Notification::class); }
}
