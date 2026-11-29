<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;

trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        static::created(fn ($model) => ActivityLog::record('created', $model));

        static::updated(function ($model) {
            $changes = collect($model->getChanges())->except(['updated_at'])->all();

            if ($changes) {
                ActivityLog::record('updated', $model, $changes);
            }
        });

        static::deleted(fn ($model) => ActivityLog::record('deleted', $model));
    }
}