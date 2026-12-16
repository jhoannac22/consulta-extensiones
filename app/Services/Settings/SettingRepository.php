<?php

namespace App\Services\Settings;

use App\Models\Setting;

class SettingRepository
{
    /**
     * @param  array<string, mixed>  $default
     * @return array<string, mixed>
     */
    public function get(string $key, array $default = []): array
    {
        $setting = Setting::query()->where('key', $key)->first();

        if ($setting === null || ! is_array($setting->value)) {
            return $default;
        }

        return $setting->value;
    }

    /**
     * @param  array<string, mixed>  $value
     */
    public function put(string $key, array $value): void
    {
        Setting::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value],
        );
    }

    /**
     * @param  array<string, mixed>  $incoming
     * @param  list<string>  $secretKeys
     * @return array<string, mixed>
     */
    public function mergeSecrets(string $key, array $incoming, array $secretKeys): array
    {
        $current = $this->get($key);

        foreach ($secretKeys as $secretKey) {
            if (! array_key_exists($secretKey, $incoming) || $incoming[$secretKey] === null || $incoming[$secretKey] === '') {
                $incoming[$secretKey] = $current[$secretKey] ?? '';
            }
        }

        return $incoming;
    }
}
