<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public const UPDATED_AT = null; // only created_at

    protected $fillable = [
        'user_id', 'action', 'subject_type', 'subject_id',
        'description', 'changes', 'ip_address', 'user_agent',
    ];

    protected function casts(): array
    {
        return ['changes' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, Model $subject, ?array $changes = null, ?int $userId = null): void
    {
        $name = class_basename($subject);

        static::create([
            'user_id'      => $userId ?? auth()->id(),
            'action'       => $action,
            'subject_type' => $name,
            'subject_id'   => $subject->getKey(),
            'description'  => ucfirst($action) . " {$name} #{$subject->getKey()}",
            'changes'      => $changes,
            'ip_address'   => request()->ip(),
            'user_agent'   => substr((string) request()->userAgent(), 0, 255),
        ]);
    }
}