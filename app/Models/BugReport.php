<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BugReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'bug_code',
        'project_id',
        'user_id',
        'title',
        'description',
        'steps_to_reproduce',
        'severity',
        'status',
        'screenshot_path',
        'reported_at',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (BugReport $bug): void {
            if (empty($bug->bug_code)) {
                $last = self::query()->orderByDesc('id')->first();
                $nextNum = 1;
                if ($last && preg_match('/BUG-(\d+)/', $last->bug_code, $matches)) {
                    $nextNum = ((int) $matches[1]) + 1;
                }
                $bug->bug_code = 'BUG-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class)->latest('created_at');
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'open' => 'Open',
            'on_progress' => 'On Progress',
            'fixed' => 'Fixed',
            default => ucfirst($status),
        };
    }

    public static function severityLabel(string $severity): string
    {
        return match ($severity) {
            'high' => 'High',
            'medium' => 'Medium',
            'low' => 'Low',
            default => ucfirst($severity),
        };
    }
}
