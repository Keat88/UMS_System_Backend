<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'faculty_id','code'];
    public function faculty()
    {
             return $this->belongsTo(Faculty::class, 'faculty_id');
    }
    public function students()
    {
        return $this->hasMany(Students::class, 'department_id');
    }
    public function departmentSubjects(){
        return $this->hasMany(DepartmentSubject::class,'department_id');
    }
}
