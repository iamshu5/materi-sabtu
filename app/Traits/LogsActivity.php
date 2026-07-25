<?php

namespace App\Traits;

use App\Models\ActivityLog;

trait LogsActivity
{
    /**
     * Kolom yang TIDAK perlu dicatat (misal password, timestamps).
     * Override di model masing-masing kalau perlu pengecualian lain:
     *
     *   protected array $logExcept = ['password', 'remember_token'];
     */
    protected function logExcept(): array
    {
        return property_exists($this, 'logExcept')
            ? $this->logExcept
            : ['password', 'remember_token', 'updated_at', 'created_at'];
    }

    protected static function bootLogsActivity(): void
    {
        static::created(function ($model) {
            ActivityLog::record(
                'created',
                $model,
                [],
                $model->only(array_diff(array_keys($model->getAttributes()), $model->logExcept())),
                class_basename($model).' baru dibuat'
            );
        });

        static::updated(function ($model) {
            $changes = $model->getChanges();
            $except = $model->logExcept();
            $changedKeys = array_diff(array_keys($changes), $except);

            if (empty($changedKeys)) {
                return; // tidak ada perubahan relevan yang perlu dicatat
            }

            $old = [];
            $new = [];
            foreach ($changedKeys as $key) {
                $old[$key] = $model->getOriginal($key);
                $new[$key] = $model->getAttribute($key);
            }

            ActivityLog::record(
                'updated',
                $model,
                $old,
                $new,
                class_basename($model).' diperbarui'
            );
        });

        static::deleted(function ($model) {
            ActivityLog::record(
                'deleted',
                $model,
                $model->only(array_diff(array_keys($model->getAttributes()), $model->logExcept())),
                [],
                class_basename($model).' dihapus'
            );
        });
    }
}
