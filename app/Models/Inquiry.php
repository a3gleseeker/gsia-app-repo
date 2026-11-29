<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Property;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use App\Models\Concerns\LogsActivity;

class Inquiry extends Model
{
    use LogsActivity;

    protected $fillable = [
        'property_id',
        'property_name', 
        'name',
        'message',
        'phone',
        'email',
        'status',
    ];

    public function property(){
        return $this->belongsTo(Property::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Inquiry $inquiry) {
            $inquiry->reference_number ??= 'INQ-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
        });
    }

    public function assignee(): BelongsTo{
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function meetings(): HasMany {
        return $this->belongsTo(Meeting::class);
    }
    

   
}
