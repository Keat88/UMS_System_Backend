<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentEnrollment extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'class_id',
        'academic_year',
        'year_level',
        'status',
    ];
    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }
    public function student()
    {
        return $this->belongsTo(Students::class);
    }
}
