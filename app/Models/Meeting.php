<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\LogsActivity;

class Meeting extends Model
{
    use LogsActivity;

    protected $fillable = [
        'inquiry_id',
        'broker_id',
        'scheduled_by',
        'starts_at',
        'ends_at',
        'mode',
        'location',
        'status',
        'notes',
    ];

    protected function casts():array{
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    public function inquiry(): BelongsTo {
        return $this->belongsTo(Inquiry::class);
    }

    public function broker(): BelongsTo {
        return $this->belongsTo(User::class, 'broker_id');
    }

    public function scopeConflicting(Builder $q, int $brokerId, Carbon $start, Carbon $end): Builder {
        return $q->where('broker_id', $brokerId)
            ->where('status', 'scheduled')
            ->where('starts_at', '<', $end)
            ->where('ends_at', '>', $start);
    }
}
