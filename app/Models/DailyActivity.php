<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyActivity extends Model
{
    protected $primaryKey = 'activity_id';
    protected $fillable = [
        'patient_id', 'caregiver_id', 'activity_date',
        'morning_med', 'afternoon_med', 'night_med',
        'breakfast', 'lunch', 'dinner',
    ];
    protected $casts = [
        'morning_med' => 'boolean',
        'afternoon_med' => 'boolean',
        'night_med' => 'boolean',
        'breakfast' => 'boolean',
        'lunch' => 'boolean',
        'dinner' => 'boolean',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
    }

    public function caregiver()
    {
        return $this->belongsTo(Employee::class, 'caregiver_id', 'emp_id');
    }
}