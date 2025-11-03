<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'credits',
        'status',
        'teacher_id',
        'major_id',
    ];

    protected $casts = [
        'credits' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('code', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }
    public function scopeByMajor($query, $majorId)
    {
        if ($majorId) {
            return $query->where('major_id', $majorId);
        }
        return $query;
    }


    // ========================================
    // RELATIONSHIPS - Các mối quan hệ dữ liệu
    // ========================================

    /**
     * Một môn học có nhiều điểm số (grades)
     * Relationship: One-to-Many
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    /**
     * Một môn học có nhiều bản ghi điểm danh (attendances)
     * Relationship: One-to-Many
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }


    /**
     * Lấy danh sách sinh viên đã đăng ký môn học này
     * Relationship: Many-to-Many (thông qua bảng grades)
     */
    public function students()
    {
        return $this->belongsToMany(Student::class, 'grades')
            ->withPivot(['midterm_score', 'final_score', 'total_score', 'grade', 'status', 'notes'])
            ->withTimestamps();
    }

    /**
     * Lấy danh sách sinh viên đã điểm danh môn học này
     * Relationship: Many-to-Many (thông qua bảng attendances)
     */
    public function enrolledStudents()
    {
        return $this->belongsToMany(Student::class, 'attendances')
            ->withPivot(['attendance_date', 'status', 'notes'])
            ->withTimestamps();
    }
    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
