<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    use HasFactory;
    protected $fillable = ['name'];
    public function factulty()
    {
        return $this->hasMany(Faculty::class, 'buildings_id');
    }
}
