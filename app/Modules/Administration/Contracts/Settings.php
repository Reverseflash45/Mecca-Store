<?php

namespace App\Modules\Administration\Contracts;

/**
 * Pembacaan kebijakan bisnis dengan key PRD §12A (AD-14).
 *
 * Implementasi default membaca tabel settings hasil seed fixture dev; UI dan
 * permission pengubahan menyusul di Story 15.1.
 */
interface Settings
{
    public function get(string $key, mixed $default = null): mixed;
}
