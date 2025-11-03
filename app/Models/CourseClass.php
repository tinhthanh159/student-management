<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'teacher_id',
        'section_code',
        'section_name',
        'semester',
        'academic_year',
        'schedule',
        'max_students',
        'status'
    ];

    protected $casts = [
        'course_id'    => 'integer',
        'teacher_id'   => 'integer',
        'class_id'     => 'integer',
        'max_students' => 'integer',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    // === Quan hệ dữ liệu ===
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function class()
    {
        // vì “class” là từ khóa, bạn nên rename model Class -> ClassModel
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // === Scope lọc ===
    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('section_code', 'like', "%{$term}%")
                ->orWhere('section_name', 'like', "%{$term}%")
                ->orWhereHas('course', fn($c) =>
                $c->where('name', 'like', "%{$term}%")
                    ->orWhere('code', 'like', "%{$term}%"));
        });
    }

    public function scopeByStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }
    // Nhãn trạng thái tiếng Việt (tiện hiển thị)
    public function getStatusLabelAttribute()
    {
        return $this->status === 'active' ? 'Hoạt động' : 'Không hoạt động';
    }
}
