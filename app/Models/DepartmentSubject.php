<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepartmentSubject extends Model
{
    use HasFactory;

    protected $table = 'department_subjects';

    protected $fillable = [
        'department_id',
        'subject_id',
        'academic_year_id',
    ];
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function subject()
    {
        return $this->belongsTo(Subjects::class);
    }

    // ទំនាក់ទំនង៖ សម្រាប់ឆ្នាំសិក្សា ណា
    public function academicYear()
    {
        return $this->belongsTo(Academic_years::class);
    }
}