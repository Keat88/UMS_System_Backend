<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;
    protected $fillable = ['name','buildings_id'];
    public function departments(){
        return $this->hasMany(Department::class,'faculty_id');
    }
    public function building(){
        return $this->belongsTo(Building::class,'buildings_id');
    }
}
