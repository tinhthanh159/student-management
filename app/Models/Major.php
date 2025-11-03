<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'department_id',
        'head_of_major',
        'status'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ===============================
    // 🔗 MỐI QUAN HỆ (RELATIONSHIPS)
    // ===============================

    /**
     * Mỗi Ngành thuộc về một Khoa
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    // Nếu muốn, có thể thêm các quan hệ khác ở đây (students, teachers,...)
}
