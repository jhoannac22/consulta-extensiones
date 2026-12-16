<?php

namespace App\Services\Audit;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     */
    public function record(string $action, ?Model $model = null, ?array $before = null, ?array $after = null): void
    {
        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => $model ? $model::class : null,
            'auditable_id' => $model?->getKey(),
            'before' => $this->redact($before),
            'after' => $this->redact($after),
        ]);
    }

    /**
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>|null
     */
    private function redact(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        foreach (['token', 'password', 'bind_password'] as $secret) {
            if (array_key_exists($secret, $values) && $values[$secret] !== null && $values[$secret] !== '') {
                $values[$secret] = '••••••••';
            }
        }

        return $values;
    }
}
