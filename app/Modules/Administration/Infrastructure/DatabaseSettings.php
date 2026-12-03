<?php

namespace App\Modules\Administration\Infrastructure;

use App\Modules\Administration\Contracts\Settings;
use App\Modules\Administration\Domain\Setting;

final class DatabaseSettings implements Settings
{
    public function get(string $key, mixed $default = null): mixed
    {
        $setting = Setting::query()->where('key', $key)->first();

        return $setting !== null ? $setting->value : $default;
    }
}
