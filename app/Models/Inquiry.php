<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Inquiry extends Model
{
    use LogsActivity;

    protected $fillable = [
        'property_id', 'property_name', 'name', 'message', 'phone', 'email',
        'status', 'reference_number', 'assigned_to',
    ];

    protected static function booted(): void
    {
        static::creating(function (Inquiry $inquiry) {
            $inquiry->reference_number ??= 'INQ-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
        });
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class);
    }
}