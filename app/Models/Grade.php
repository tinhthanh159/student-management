<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_id',
        'midterm_score',
        'final_score',
        'total_score',
        'grade',
        'gpa_4', // <-- thêm gpa_4 vào fillable
        'status',
        'notes',
    ];

    protected $casts = [
        'midterm_score' => 'decimal:2',
        'final_score'   => 'decimal:2',
        'total_score'   => 'decimal:2',
        'gpa_4'         => 'decimal:2',   // <-- cast gpa_4
        'student_id'    => 'integer',
        'course_id'     => 'integer',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    /* ---------------- RELATIONS ---------------- */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /* ---------------- LOGIC ---------------- */
    /**
     * Tính total_score, grade (A–F), status, gpa_4 (0.00–4.00).
     * - total = 40% giữa kỳ + 60% cuối kỳ
     * - Quy đổi:
     *   A = 4.00, B = 3.00, C = 2.00, D = 1.00, F = 0.00
     */
    public function calculateTotalGrade(): void
    {
        if ($this->midterm_score !== null && $this->final_score !== null) {
            $this->total_score = round($this->midterm_score * 0.4 + $this->final_score * 0.6, 2);

            if ($this->total_score >= 8.5)      $this->grade = 'A';
            elseif ($this->total_score >= 7.0)  $this->grade = 'B';
            elseif ($this->total_score >= 5.5)  $this->grade = 'C';
            elseif ($this->total_score >= 4.0)  $this->grade = 'D';
            else                                 $this->grade = 'F';

            $this->gpa_4 = match ($this->grade) {
                'A' => 4.00,
                'B' => 3.00,
                'C' => 2.00,
                'D' => 1.00,
                default => 0.00,
            };

            $this->status = $this->grade === 'F' ? 'failed' : 'passed';
        }
    }

    /**
     * Đảm bảo mỗi lần lưu đều có gpa_4 đồng bộ với grade/total_score.
     */
    protected static function booted(): void
    {
        static::saving(function (Grade $grade) {
            // Nếu controller đã gọi calculateTotalGrade() thì sẽ giữ nguyên.
            // Nếu chưa gọi, mình sẽ tự tính ở đây.
            if ($grade->midterm_score !== null && $grade->final_score !== null) {
                $grade->calculateTotalGrade();
            } elseif ($grade->grade) {
                // Trường hợp chỉ có grade, vẫn suy ra gpa_4
                $grade->gpa_4 = match ($grade->grade) {
                    'A' => 4.00,
                    'B' => 3.00,
                    'C' => 2.00,
                    'D' => 1.00,
                    default => 0.00,
                };
            }
        });
    }

    /* ---------------- SCOPES ---------------- */
    public function scopeByStudent($q, $studentId)
    {
        return $q->where('student_id', $studentId);
    }
    public function scopeByCourse($q, $courseId)
    {
        return $q->where('course_id', $courseId);
    }
    public function scopeByGrade($q, $grade)
    {
        return $q->where('grade', $grade);
    }
    public function scopeByStatus($q, $status)
    {
        return $q->where('status', $status);
    }
    public function scopePassed($q)
    {
        return $q->where('status', 'passed');
    }
    public function scopeFailed($q)
    {
        return $q->where('status', 'failed');
    }
    public function scopeByScoreRange($q, $min, $max)
    {
        return $q->whereBetween('total_score', [$min, $max]);
    }
    public function scopeHighGrades($q)
    {
        return $q->whereIn('grade', ['A', 'B']);
    }
    public function scopeLowGrades($q)
    {
        return $q->whereIn('grade', ['D', 'F']);
    }

    /* ---------------- ACCESSORS (hiển thị) ---------------- */
    public function getGpa4TextAttribute(): string
    {
        // Ví dụ hiển thị “3.00 (B)”
        if ($this->gpa_4 === null) return '—';
        $gpa = number_format((float)$this->gpa_4, 2);
        return $this->grade ? "{$gpa} ({$this->grade})" : $gpa;
    }

    public function getGradeColorAttribute(): string
    {
        return match ($this->grade) {
            'A' => 'success',
            'B' => 'info',
            'C' => 'warning',
            'D' => 'secondary',
            'F' => 'danger',
            default => 'secondary'
        };
    }

    public function getGradeTextAttribute(): string
    {
        return match ($this->grade) {
            'A' => 'Xuất sắc',
            'B' => 'Giỏi',
            'C' => 'Khá',
            'D' => 'Trung bình',
            'F' => 'Kém',
            default => 'Chưa xếp loại'
        };
    }

    public function getStatusTextAttribute(): string
    {
        return match ($this->status) {
            'passed'     => 'Đậu',
            'failed'     => 'Rớt',
            'incomplete' => 'Chưa hoàn thành',
            default      => 'Không xác định'
        };
    }

    public function getIsPassedAttribute(): bool
    {
        return $this->status === 'passed';
    }
    public function getIsFailedAttribute(): bool
    {
        return $this->status === 'failed';
    }
}
