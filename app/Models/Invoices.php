<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoices extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'title',
        'amount',
        'paid_amount',
        'status',
        'due_date',
    ];

    /**
     * Relationship: វិក្កយបត្រនីមួយៗជាកម្មសិទ្ធិរបស់សិស្សម្នាក់
     */
    public function student()
    {
        return $this->belongsTo(Students::class, 'student_id');
    }
}
