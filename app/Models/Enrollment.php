<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $table = 'enrollments';

    protected $fillable = [
        'student_id',
        'course_class_id',
        'status',
        'enrolled_at'
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
    ];

    // ==========================
    // QUAN HỆ (RELATIONSHIPS)
    // ==========================

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function courseClass()
    {
        return $this->belongsTo(CourseClass::class);
    }
}
