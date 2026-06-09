<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class OperationalStatusService
{
    /**
     * @return array{overall: string, checked_at: Carbon, components: list<array<string, string>>}
     */
    public function snapshot(): array
    {
        $components = [
            $this->check('Application runtime', 'Core application container and configuration loaded.', fn () => app()->isDownForMaintenance() ? 'degraded' : 'operational'),
            $this->check('Database', 'Primary database connection responds to a read probe.', function (): string {
                DB::select('select 1');

                return 'operational';
            }),
            $this->check('Cache', 'Cache store can write and read operational probe data.', function (): string {
                $key = 'luminary:status:'.now()->timestamp;
                Cache::put($key, 'ok', 30);

                return Cache::get($key) === 'ok' ? 'operational' : 'degraded';
            }),
            $this->check('Storage', 'Local application storage can persist operational evidence.', function (): string {
                $path = 'status/.probe';
                Storage::disk('local')->put($path, now()->toIso8601String());
                Storage::disk('local')->delete($path);

                return 'operational';
            }),
            $this->check('Queue configuration', 'Queue driver is configured for background jobs.', fn () => config('queue.default') === 'sync' ? 'degraded' : 'operational'),
            $this->check('Mail configuration', 'Mail transport is configured for contact and staff communication.', fn () => config('mail.default') ? 'operational' : 'degraded'),
            $this->check('Public discovery', 'robots, sitemap, LLM, manifest, and OpenAPI assets are present.', function (): string {
                foreach (['robots.txt', 'sitemap.xml', 'llms.txt', 'llms-full.txt', 'ai.txt', 'site.webmanifest', 'openapi.yaml'] as $file) {
                    if (! is_file(public_path($file))) {
                        return 'degraded';
                    }
                }

                return 'operational';
            }),
            $this->check('External monitoring', 'Production uptime provider and incident channel configuration.', fn () => config('luminary.operations.monitoring_provider_url') ? 'operational' : 'degraded'),
        ];

        return [
            'overall' => $this->overall($components),
            'checked_at' => now(),
            'components' => $components,
        ];
    }

    /**
     * @return array{name: string, description: string, status: string, detail: string}
     */
    private function check(string $name, string $description, callable $callback): array
    {
        try {
            $status = $callback();

            return [
                'name' => $name,
                'description' => $description,
                'status' => in_array($status, ['operational', 'degraded', 'down'], true) ? $status : 'degraded',
                'detail' => $status === 'operational' ? 'Probe passed.' : 'Attention required before production certification.',
            ];
        } catch (Throwable $exception) {
            report($exception);

            return [
                'name' => $name,
                'description' => $description,
                'status' => 'down',
                'detail' => $exception->getMessage(),
            ];
        }
    }

    /**
     * @param  list<array<string, string>>  $components
     */
    private function overall(array $components): string
    {
        $statuses = collect($components)->pluck('status');

        if ($statuses->contains('down')) {
            return 'down';
        }

        if ($statuses->contains('degraded')) {
            return 'degraded';
        }

        return 'operational';
    }
}
