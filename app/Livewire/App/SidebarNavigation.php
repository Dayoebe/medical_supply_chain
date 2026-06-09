<?php

namespace App\Livewire\App;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;
use Livewire\Component;

class SidebarNavigation extends Component
{
    public function render(): View
    {
        $user = auth()->user();
        $roleName = $user?->getRoleNames()->first() ?? 'default';
        $groups = $this->groupsForRole($roleName);

        return view('livewire.app.sidebar-navigation', [
            'user' => $user,
            'roleLabel' => $roleName === 'default' ? 'Workspace' : ucwords(str_replace('-', ' ', $roleName)),
            'initials' => $this->initials($user?->name ?? 'User'),
            'groups' => $groups,
            'mobileItems' => $this->mobileItems($groups),
        ]);
    }

    /**
     * @return list<array{label: string, items: list<array<string, mixed>>}>
     */
    private function groupsForRole(string $roleName): array
    {
        $configuredGroups = config("luminary.navigation.{$roleName}", config('luminary.navigation.default', []));

        return collect($configuredGroups)
            ->map(function (array $group): array {
                $items = collect($group['items'] ?? [])
                    ->map(fn (array $item): array => $this->prepareItem($item))
                    ->filter(fn (array $item): bool => $item['visible'])
                    ->values()
                    ->all();

                return [
                    'label' => $group['label'] ?? 'Navigation',
                    'items' => $items,
                ];
            })
            ->filter(fn (array $group): bool => count($group['items']) > 0)
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareItem(array $item): array
    {
        $children = collect($item['children'] ?? [])
            ->map(fn (array $child): array => $this->prepareChild($child))
            ->filter(fn (array $child): bool => $child['visible'])
            ->values()
            ->all();

        $visible = $this->hasRoute($item) || count($children) > 0 || isset($item['url']);
        $isActive = $this->isActive($item) || collect($children)->contains(fn (array $child): bool => $child['is_active']);

        return [
            ...$item,
            'children' => $children,
            'visible' => $visible,
            'url' => $this->urlFor($item),
            'is_active' => $isActive,
            'accent' => $item['accent'] ?? 'bg-cyan-300',
            'icon' => $item['icon'] ?? 'dashboard',
            'short' => $item['short'] ?? $item['label'],
            'mobile' => $item['mobile'] ?? false,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareChild(array $child): array
    {
        return [
            ...$child,
            'visible' => $this->hasRoute($child) || isset($child['url']),
            'url' => $this->urlFor($child),
            'is_active' => $this->isActive($child),
        ];
    }

    /**
     * @param  list<array{label: string, items: list<array<string, mixed>>}>  $groups
     * @return list<array<string, mixed>>
     */
    private function mobileItems(array $groups): array
    {
        return collect($groups)
            ->flatMap(fn (array $group): array => $group['items'])
            ->filter(fn (array $item): bool => (bool) ($item['mobile'] ?? false))
            ->take(5)
            ->values()
            ->all();
    }

    private function hasRoute(array $item): bool
    {
        return isset($item['route']) && Route::has($item['route']);
    }

    private function urlFor(array $item): string
    {
        if (isset($item['url'])) {
            return $item['url'];
        }

        if ($this->hasRoute($item)) {
            return route($item['route']);
        }

        return '#';
    }

    private function isActive(array $item): bool
    {
        $patterns = $item['active'] ?? ($item['route'] ?? null);

        if (! $patterns) {
            return false;
        }

        return request()->routeIs(...(array) $patterns);
    }

    private function initials(string $name): string
    {
        $initials = collect(explode(' ', trim($name)))
            ->filter()
            ->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->implode('');

        return $initials !== '' ? $initials : 'U';
    }
}
