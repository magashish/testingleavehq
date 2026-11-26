<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationOverride extends Model
{
    protected $fillable = ['user_id', 'start_date', 'end_date', 'location', 'notes'];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function locationLabel(): string
    {
        return ['office' => 'In office', 'remote' => 'Remote', 'wfh' => 'WFH'][$this->location] ?? $this->location;
    }
}
