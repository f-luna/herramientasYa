<?php

namespace App\Support;

class ToolRegistry
{
    /**
     * @return array<string, array{label: string, component: class-string}>
     */
    public function all(): array
    {
        return config('herramientasya.tools', []);
    }

    /**
     * @return array<string, string>
     */
    public function options(): array
    {
        return collect($this->all())
            ->map(fn (array $tool): string => $tool['label'])
            ->all();
    }

    /**
     * @return array{label: string, component: class-string}|null
     */
    public function get(string $key): ?array
    {
        return $this->all()[$key] ?? null;
    }

    /**
     * @return class-string|null
     */
    public function component(string $key): ?string
    {
        return $this->get($key)['component'] ?? null;
    }
}
