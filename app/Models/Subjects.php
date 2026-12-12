<?php

namespace App\Models;

use Database\Factories\SubjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subjects extends Model
{
    use HasFactory;

    protected $fillable = ['subject_name', 'image', 'code'];

    protected static function newFactory()
    {
        return SubjectFactory::new();
    }

    public function timeTables()
    {
        return $this->hasMany(TimeTables::class);
    }

    public function departmentSubjects()
    {
        return $this->hasMany(DepartmentSubject::class, 'subject_id');
    }

    public function departments()
    {
        return $this->belongsToMany(Department::class, 'department_subjects', 'subject_id', 'department_id')
            ->withPivot('academic_year_id');
    }

    public function exams()
    {
        return $this->hasMany(Exams::class);
    }

    /**
     * Relationship: មុខវិជ្ជាing មួយអាចមានពិន្ទុជាច្រើនរបស់សិស្សផ្សេងៗគ្នា
     */
    public function grades()
    {
        return $this->hasMany(Grades::class, 'subject_id');
    }
}
