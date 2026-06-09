<?php

namespace App\Console\Commands;

use App\Models\ApiToken;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;

class IssueApiToken extends Command
{
    protected $signature = 'luminary:api-token
        {email : Staff user email that will own the token}
        {name=Integration : Human-readable token name}
        {--ability=* : Comma-separated API abilities}
        {--expires= : Optional expiry date, for example 2026-12-31}';

    protected $description = 'Issue a one-time Luminary integration API token.';

    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No user exists with that email address.');

            return self::FAILURE;
        }

        $abilities = collect(explode(',', (string) $this->option('ability')))
            ->map(fn (string $ability): string => trim($ability))
            ->filter()
            ->values()
            ->all();

        $expiresAt = $this->option('expires')
            ? CarbonImmutable::parse($this->option('expires'))->endOfDay()
            : null;

        $issued = ApiToken::issue(
            user: $user,
            name: (string) $this->argument('name'),
            abilities: count($abilities) > 0 ? $abilities : ['*'],
            expiresAt: $expiresAt
        );

        $this->info('API token issued. Store this value now; only the hash is retained.');
        $this->line($issued['plain_text_token']);

        return self::SUCCESS;
    }
}
