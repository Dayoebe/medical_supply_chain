<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OperationsReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_openapi_and_status_endpoints_render(): void
    {
        $this->get('/openapi.yaml')
            ->assertOk()
            ->assertSee('openapi: 3.1.0');

        $this->get('/api/openapi.yaml')
            ->assertOk()
            ->assertSee('Luminary Integration API');

        $this->get('/status.json')
            ->assertOk()
            ->assertJsonStructure([
                'status',
                'checked_at',
                'components' => [
                    '*' => ['name', 'description', 'status', 'detail'],
                ],
            ]);
    }

    public function test_operational_artisan_commands_run(): void
    {
        $this->artisan('luminary:backup --dry-run')
            ->assertExitCode(0);

        $this->artisan('luminary:performance-smoke --iterations=2')
            ->assertExitCode(0);
    }

    public function test_restore_command_verifies_manifest_without_force(): void
    {
        $payload = 'select 1;';
        Storage::disk('local')->makeDirectory('backups');
        Storage::disk('local')->put('backups/test.sql', $payload);
        Storage::disk('local')->put('backups/test.manifest.json', json_encode([
            'path' => 'backups/test.sql',
            'sha256' => hash('sha256', $payload),
            'encrypted' => false,
        ], JSON_THROW_ON_ERROR));

        $this->artisan('luminary:backup:restore backups/test.manifest.json')
            ->assertExitCode(0);
    }
}
