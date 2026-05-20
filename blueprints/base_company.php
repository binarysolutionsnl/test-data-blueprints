<?php

/**
 * base-company — in-memory blueprint (no database writes).
 *
 * Uses ->tap() with plain objects to demonstrate the package without requiring
 * specific Eloquent models. This blueprint is safe to combine with ->snapshot()
 * because it never writes to the database.
 *
 * In a real application you would replace these tap() steps with:
 *
 *   ->create(\App\Models\Company::factory(), as: 'company')
 *   ->create(\App\Models\User::factory()->count(3), as: 'users', for: '@company')
 *
 * ⚠ If you do that, remove ->snapshot() and call clearBlueprintSnapshots()
 *   in your test setUp() when using RefreshDatabase.
 */

use BinarySolutions\TestDataBlueprints\Fluent\Blueprint;

return Blueprint::define('base-company')
    ->at('2025-01-01')
    ->tap(function ($ctx, $result) {
        return (object) ['id' => 10, 'name' => 'ACME BV'];
    }, as: 'company')
    ->tap(function ($ctx, $result) {
        $n = (int) $ctx->param('users', 3);
        return collect(range(1, $n))->map(
            fn ($i) => (object) ['id' => $i, 'company_id' => $result->get('company')->id]
        );
    }, as: 'users')
    ->snapshot(); // safe: no DB writes in this blueprint
