<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name', 'roll_number', 'gender',
        'date_of_birth', 'phone',
        'guardian_name', 'guardian_phone',
        'class_room_id'
    ];

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function fees()
    {
        return $this->hasMany(Fee::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }
}
