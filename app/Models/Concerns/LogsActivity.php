<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        static::created(fn (Model $model) => $model->recordActivity('created'));

        static::updated(function (Model $model) {
            $changes = $model->activityChanges();

            if ($changes) {
                $model->recordActivity('updated', $changes);
            }
        });

        static::deleted(fn (Model $model) => $model->recordActivity('deleted'));
    }

    /** Fields whose values must never be written to the log. */
    public function activityHiddenFields(): array
    {
        return [
            'password',
            'remember_token',
            'app_authentication_secret',
            'app_authentication_recovery_codes',
        ];
    }

    public function activityLabel(): string
    {
        foreach (['name', 'title', 'code', 'email', 'key'] as $field) {
            if (filled($this->getAttribute($field))) {
                return Str::limit((string) $this->getAttribute($field), 120);
            }
        }

        return '#'.$this->getKey();
    }

    public function activityChanges(): array
    {
        $hidden = $this->activityHiddenFields();
        $out = [];

        foreach ($this->getChanges() as $key => $new) {
            if ($key === 'updated_at') {
                continue;
            }

            $out[$key] = in_array($key, $hidden, true)
                ? ['old' => '(hidden)', 'new' => '(hidden)']
                : [
                    'old' => static::activityValue($this->getOriginal($key)),
                    'new' => static::activityValue($new),
                ];
        }

        return $out;
    }

    protected static function activityValue(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }

        if (is_array($value) || is_object($value)) {
            return Str::limit((string) json_encode($value, JSON_UNESCAPED_UNICODE), 300);
        }

        return Str::limit((string) $value, 300);
    }

    protected function recordActivity(string $action, ?array $changes = null): void
    {
        try {
            $user = Filament::auth()->user();

            if (! $user) {
                return; // only staff actions in the admin are logged
            }

            ActivityLog::create([
                'user_id' => $user->getAuthIdentifier(),
                'action' => $action,
                'subject_type' => $this->getMorphClass(),
                'subject_id' => $this->getKey(),
                'subject_label' => $this->activityLabel(),
                'changes' => $changes,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            report($e); // logging must never break a save
        }
    }
}
