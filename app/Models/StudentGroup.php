<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',             // ឈ្មោះក្រុម ឧ. "SE-Year 1-Sec A"
        'department_id',    // ស្ថិតក្រោមដេប៉ាតឺម៉ង់ណា
        'academic_year_id', // ឆ្នាំសិក្សាណា
        'year_level',       // ឆ្នាំទី១, ទី២, ទី៣, ទី៤
        'section',          // ក្រុម A, B, ...
    ];

    /**
     * Relationship: ក្រុមនិស្សិតនេះស្ថិតក្រោមដេប៉ាតឺម៉ង់ណា
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * Relationship: ក្រុមនិស្សិតនេះស្ថិតក្នុងឆ្នាំសិក្សាណា
     */
    public function academicYear()
    {
        return $this->belongsTo(Academic_years::class, 'academic_year_id');
    }

    /**
     * Relationship: ក្រុមនិស្សិតមួយមានសិស្សច្រើននាក់
     */
    public function students()
    {
        return $this->hasMany(Students::class, 'student_group_id');
        // លុះត្រាតែតារាង students របស់អ្នកមាន column 'student_group_id'
    }
}
