<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Students extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_phone', 
        'student_name', 
        'department_id', 
        'email', 
        'class_id', 
        'parent_id', 
        'roll_number', 
        'date_of_birth', 
        'gender', 
        'address', 
        'student_image'
    ];

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function parent()
    {
        return $this->belongsTo(Parents::class, 'parent_id');
    }

    public function fees()
    {
        return $this->hasMany(Fee::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id', 'id');
    }

    public function results()
    {
        return $this->hasMany(Resulte::class);
    }

    public function scores()
    {
        return $this->hasMany(Scores::class, 'student_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    // ==========================================
    // 💡 បន្ថែម Relationship ថ្មីៗនៅទីនេះ៖
    // ==========================================

    /**
     * តាមដានប្រវត្តិសិក្សាចាប់ពីឆ្នាំទី១ ដល់ឆ្នាំទី៤ (Multi-year Enrollment)
     */
    public function enrollments()
    {
        return $this->hasMany(StudentEnrollment::class, 'student_id');
    }

    /**
     * សម្រាប់ភ្ជាប់ទៅនឹងតារាងពិន្ទុ (Grades Table) ដែលយើងទើបបង្កើត
     */
    public function grades()
    {
        return $this->hasMany(Grades::class, 'student_id');
    }

    /**
     * សម្រាប់ភ្ជាប់ទៅនឹងតារាងវិក្កយបត្រប្រាក់សិក្សា (Invoices Table)
     */
    public function invoices()
    {
        return $this->hasMany(Invoices::class, 'student_id');
    }
}