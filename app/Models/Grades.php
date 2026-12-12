<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grades extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'academic_year',
        'midterm_score',
        'final_score',
        'total_score',
        'letter_grade',
        'grade_point',
    ];

    /**
     * Relationship: ពិន្ទុនេះជាកម្មសិទ្ធិរបស់សិស្សម្នាក់
     */
    public function student()
    {
        return $this->belongsTo(Students::class, 'student_id');
    }

    /**
     * Relationship: ពិន្ទុនេះស្ថិតក្រោមមុខវិជ្ជានីមួយៗ
     */
    public function subject()
    {
        return $this->belongsTo(Subjects::class, 'subject_id');
    }
}
