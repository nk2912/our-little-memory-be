<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'special_date_id', 'type', 'channel', 'sent', 'scheduled_at'];

    protected function casts(): array
    {
        return ['sent' => 'boolean', 'scheduled_at' => 'datetime'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function specialDate() { return $this->belongsTo(SpecialDate::class); }
}
