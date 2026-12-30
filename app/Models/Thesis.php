<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Thesis extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'supervisor_id',
        'title',
        'topic_area',
        'academic_year',
        'status',
        'progress_percent',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(ThesisChapter::class)->orderBy('order_index');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(GuidanceSchedule::class)->orderByDesc('scheduled_at');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(GuidanceLog::class)->orderByDesc('session_number');
    }

    public function recalculateProgress(): void
    {
        $chapters = $this->chapters()->get();
        $total = $chapters->count();
        if ($total === 0) {
            $this->update(['progress_percent' => 0]);
            return;
        }

        $approved = $chapters->where('status', 'disetujui')->count();
        $percent = (int) round(($approved / $total) * 100);

        $status = $this->status;
        if ($percent === 100) {
            $status = 'siap_sidang';
        } elseif ($approved >= 1 && $status === 'proposal') {
            $status = 'bimbingan';
        }

        $this->update([
            'progress_percent' => $percent,
            'status' => $status,
        ]);
    }
}
