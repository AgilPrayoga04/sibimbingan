<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuidanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'thesis_id',
        'schedule_id',
        'chapter_id',
        'session_number',
        'meeting_date',
        'discussion_summary',
        'action_items',
        'verified_by_lecturer',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'meeting_date' => 'date',
            'verified_by_lecturer' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    public function thesis(): BelongsTo
    {
        return $this->belongsTo(Thesis::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(GuidanceSchedule::class, 'schedule_id');
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(ThesisChapter::class, 'chapter_id');
    }
}
