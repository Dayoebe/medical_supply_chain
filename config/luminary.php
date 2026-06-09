<?php

return [
    'operations' => [
        'status_check_timeout' => env('LUMINARY_STATUS_TIMEOUT', 5),
        'monitoring_provider_url' => env('LUMINARY_MONITORING_URL'),
        'incident_report_url' => env('LUMINARY_INCIDENT_REPORT_URL'),
        'production_domain' => env('LUMINARY_PRODUCTION_DOMAIN', 'luminary.health'),
    ],

    'backups' => [
        'disk' => env('LUMINARY_BACKUP_DISK', 'local'),
        'path' => env('LUMINARY_BACKUP_PATH', 'backups'),
        'encrypt' => env('LUMINARY_BACKUP_ENCRYPT', false),
        'retention_days' => env('LUMINARY_BACKUP_RETENTION_DAYS', 30),
        'scheduled_time' => env('LUMINARY_BACKUP_SCHEDULE_TIME', '01:30'),
    ],

    'performance' => [
        'report_path' => env('LUMINARY_PERFORMANCE_REPORT_PATH', 'performance'),
        'default_iterations' => env('LUMINARY_PERFORMANCE_ITERATIONS', 50),
        'verification_p95_target_ms' => env('LUMINARY_VERIFICATION_P95_TARGET_MS', 750),
    ],

    'navigation' => [
        'default' => [
            [
                'label' => 'Workspace',
                'items' => [
                    ['label' => 'Dashboard', 'short' => 'Home', 'route' => 'dashboard', 'active' => 'dashboard', 'accent' => 'bg-cyan-300', 'icon' => 'dashboard', 'mobile' => true],
                ],
            ],
        ],

        'super-admin' => [
            [
                'label' => 'Command',
                'items' => [
                    ['label' => 'Command Center', 'short' => 'Home', 'route' => 'super-admin.dashboard', 'active' => 'super-admin.dashboard', 'accent' => 'bg-cyan-300', 'icon' => 'dashboard', 'mobile' => true],
                    ['label' => 'Staff Delegation', 'short' => 'Staff', 'route' => 'super-admin.staff', 'active' => 'super-admin.staff', 'accent' => 'bg-amber-300', 'icon' => 'staff', 'mobile' => true],
                ],
            ],
            [
                'label' => 'Governance',
                'items' => [
                    [
                        'label' => 'Regulatory Setup',
                        'short' => 'Setup',
                        'route' => 'regulator.organizations',
                        'active' => ['regulator.organizations', 'regulator.drug-types', 'regulator.licenses'],
                        'accent' => 'bg-rose-500',
                        'icon' => 'organizations',
                        'mobile' => true,
                        'children' => [
                            ['label' => 'Organizations', 'route' => 'regulator.organizations', 'active' => 'regulator.organizations'],
                            ['label' => 'Drug Registry', 'route' => 'regulator.drug-types', 'active' => 'regulator.drug-types'],
                            ['label' => 'Licensing', 'route' => 'regulator.licenses', 'active' => 'regulator.licenses'],
                        ],
                    ],
                    [
                        'label' => 'Oversight',
                        'short' => 'Audit',
                        'route' => 'regulator.audit',
                        'active' => ['regulator.audit', 'regulator.units', 'regulator.transfers'],
                        'accent' => 'bg-zinc-100',
                        'icon' => 'audit',
                        'children' => [
                            ['label' => 'Medicine Units', 'route' => 'regulator.units', 'active' => 'regulator.units'],
                            ['label' => 'Transfers', 'route' => 'regulator.transfers', 'active' => 'regulator.transfers'],
                            ['label' => 'Audit Trail', 'route' => 'regulator.audit', 'active' => 'regulator.audit'],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Public & System',
                'items' => [
                    ['label' => 'Verify Medicine', 'short' => 'Verify', 'route' => 'verify.index', 'active' => ['verify.index', 'verify.show'], 'accent' => 'bg-cyan-300', 'icon' => 'verify', 'mobile' => true],
                    ['label' => 'Live Status', 'short' => 'Status', 'route' => 'status', 'active' => 'status', 'accent' => 'bg-emerald-300', 'icon' => 'status'],
                    ['label' => 'API Integrations', 'short' => 'API', 'route' => 'api-integrations', 'active' => 'api-integrations', 'accent' => 'bg-amber-300', 'icon' => 'api'],
                ],
            ],
            [
                'label' => 'Account',
                'items' => [
                    ['label' => 'Profile & 2FA', 'short' => 'Profile', 'route' => 'profile.edit', 'active' => ['profile.edit', 'profile.two-factor.setup'], 'accent' => 'bg-amber-300', 'icon' => 'profile'],
                ],
            ],
        ],

        'regulator' => [
            [
                'label' => 'Command',
                'items' => [
                    ['label' => 'Command Center', 'short' => 'Home', 'route' => 'regulator.dashboard', 'active' => 'regulator.dashboard', 'accent' => 'bg-cyan-300', 'icon' => 'dashboard', 'mobile' => true],
                ],
            ],
            [
                'label' => 'Regulatory Program',
                'items' => [
                    [
                        'label' => 'Registry & Licensing',
                        'short' => 'Registry',
                        'route' => 'regulator.drug-types',
                        'active' => ['regulator.drug-types', 'regulator.organizations', 'regulator.licenses'],
                        'accent' => 'bg-amber-300',
                        'icon' => 'licenses',
                        'mobile' => true,
                        'children' => [
                            ['label' => 'Drug Registry', 'route' => 'regulator.drug-types', 'active' => 'regulator.drug-types'],
                            ['label' => 'Organizations', 'route' => 'regulator.organizations', 'active' => 'regulator.organizations'],
                            ['label' => 'Licensing', 'route' => 'regulator.licenses', 'active' => 'regulator.licenses'],
                        ],
                    ],
                    [
                        'label' => 'Traceability Oversight',
                        'short' => 'Trace',
                        'route' => 'regulator.units',
                        'active' => ['regulator.units', 'regulator.transfers', 'regulator.audit'],
                        'accent' => 'bg-rose-500',
                        'icon' => 'audit',
                        'mobile' => true,
                        'children' => [
                            ['label' => 'Medicine Units', 'route' => 'regulator.units', 'active' => 'regulator.units'],
                            ['label' => 'Transfers', 'route' => 'regulator.transfers', 'active' => 'regulator.transfers'],
                            ['label' => 'Audit Trail', 'route' => 'regulator.audit', 'active' => 'regulator.audit'],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Public & System',
                'items' => [
                    ['label' => 'Verify Medicine', 'short' => 'Verify', 'route' => 'verify.index', 'active' => ['verify.index', 'verify.show'], 'accent' => 'bg-cyan-300', 'icon' => 'verify', 'mobile' => true],
                    ['label' => 'Live Status', 'short' => 'Status', 'route' => 'status', 'active' => 'status', 'accent' => 'bg-emerald-300', 'icon' => 'status'],
                    ['label' => 'API Integrations', 'short' => 'API', 'route' => 'api-integrations', 'active' => 'api-integrations', 'accent' => 'bg-amber-300', 'icon' => 'api'],
                ],
            ],
        ],

        'manufacturer' => [
            [
                'label' => 'Command',
                'items' => [
                    ['label' => 'Command Center', 'short' => 'Home', 'route' => 'manufacturer.dashboard', 'active' => 'manufacturer.dashboard', 'accent' => 'bg-cyan-300', 'icon' => 'dashboard', 'mobile' => true],
                ],
            ],
            [
                'label' => 'Production',
                'items' => [
                    [
                        'label' => 'Batch Operations',
                        'short' => 'Batch',
                        'route' => 'manufacturer.batches',
                        'active' => ['manufacturer.batches', 'manufacturer.units'],
                        'accent' => 'bg-amber-300',
                        'icon' => 'drugs',
                        'mobile' => true,
                        'children' => [
                            ['label' => 'Batch Control', 'route' => 'manufacturer.batches', 'active' => 'manufacturer.batches'],
                            ['label' => 'Generate Units', 'route' => 'manufacturer.units', 'active' => 'manufacturer.units'],
                        ],
                    ],
                    [
                        'label' => 'Distribution',
                        'short' => 'Move',
                        'route' => 'manufacturer.transfers',
                        'active' => 'manufacturer.transfers',
                        'accent' => 'bg-emerald-300',
                        'icon' => 'transfers',
                        'mobile' => true,
                        'children' => [
                            ['label' => 'Transfer History', 'route' => 'manufacturer.transfers', 'active' => 'manufacturer.transfers'],
                            ['label' => 'Public Verification', 'route' => 'verify.index', 'active' => ['verify.index', 'verify.show']],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'System',
                'items' => [
                    ['label' => 'Live Status', 'short' => 'Status', 'route' => 'status', 'active' => 'status', 'accent' => 'bg-cyan-300', 'icon' => 'status'],
                    ['label' => 'Profile & 2FA', 'short' => 'Profile', 'route' => 'profile.edit', 'active' => ['profile.edit', 'profile.two-factor.setup'], 'accent' => 'bg-rose-500', 'icon' => 'profile'],
                ],
            ],
        ],

        'pharmacy' => [
            [
                'label' => 'Command',
                'items' => [
                    ['label' => 'Command Center', 'short' => 'Home', 'route' => 'pharmacy.dashboard', 'active' => 'pharmacy.dashboard', 'accent' => 'bg-cyan-300', 'icon' => 'dashboard', 'mobile' => true],
                ],
            ],
            [
                'label' => 'Pharmacy Flow',
                'items' => [
                    [
                        'label' => 'Receiving',
                        'short' => 'Receive',
                        'route' => 'pharmacy.incoming',
                        'active' => 'pharmacy.incoming',
                        'accent' => 'bg-amber-300',
                        'icon' => 'incoming',
                        'mobile' => true,
                        'children' => [
                            ['label' => 'Incoming Receipts', 'route' => 'pharmacy.incoming', 'active' => 'pharmacy.incoming'],
                        ],
                    ],
                    [
                        'label' => 'Stock & Verification',
                        'short' => 'Stock',
                        'route' => 'pharmacy.stock',
                        'active' => ['pharmacy.stock', 'verify.index', 'verify.show'],
                        'accent' => 'bg-rose-500',
                        'icon' => 'stock',
                        'mobile' => true,
                        'children' => [
                            ['label' => 'Stock Control', 'route' => 'pharmacy.stock', 'active' => 'pharmacy.stock'],
                            ['label' => 'Public Verification', 'route' => 'verify.index', 'active' => ['verify.index', 'verify.show']],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'System',
                'items' => [
                    ['label' => 'Live Status', 'short' => 'Status', 'route' => 'status', 'active' => 'status', 'accent' => 'bg-cyan-300', 'icon' => 'status'],
                    ['label' => 'Profile & 2FA', 'short' => 'Profile', 'route' => 'profile.edit', 'active' => ['profile.edit', 'profile.two-factor.setup'], 'accent' => 'bg-amber-300', 'icon' => 'profile'],
                ],
            ],
        ],
    ],
];
