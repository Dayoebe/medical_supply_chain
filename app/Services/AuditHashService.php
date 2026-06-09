<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class AuditHashService
{
    public function make(string $event, array $payload = [], ?string $previousHash = null): string
    {
        ksort($payload);

        return hash('sha256', json_encode([
            'event' => $event,
            'payload' => $payload,
            'previous_hash' => $previousHash,
            'timestamp' => now()->toJSON(),
        ], JSON_THROW_ON_ERROR));
    }

    public function log(string $event, Model $model, ?object $causer = null, array $properties = []): void
    {
        activity('supply-chain')
            ->event($event)
            ->causedBy($causer)
            ->performedOn($model)
            ->withProperties($properties)
            ->log($event);
    }
}
