<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ThesisChapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'thesis_id',
        'chapter_code',
        'chapter_name',
        'order_index',
        'status',
        'document_url',
        'student_note',
        'submitted_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function thesis(): BelongsTo
    {
        return $this->belongsTo(Thesis::class);
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(Revision::class, 'chapter_id')->latest();
    }
}
