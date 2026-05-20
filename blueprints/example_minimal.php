<?php

/**
 * example:minimal — simplest possible blueprint for orientation.
 *
 * A good first blueprint to run when evaluating the package:
 *
 *   php artisan blueprints:run example:minimal --param=users=5
 *
 * Notice the colon in the name 'example:minimal'. Blueprint names are
 * arbitrary strings; colons, hyphens, and slashes can all be used for
 * namespacing (e.g. 'company:onboarding', 'company:suspended').
 *
 * This blueprint only creates in-memory objects — no database involved.
 * It is therefore safe to use ->snapshot().
 */

use BinarySolutions\TestDataBlueprints\Fluent\Blueprint;

return Blueprint::define('example:minimal')
    ->tap(function ($ctx, $result) {
        return collect(range(1, (int) $ctx->param('users', 3)))
            ->map(fn ($i) => (object) ['id' => $i, 'role' => 'user']);
    }, as: 'users')
    ->tap(function ($ctx, $result) {
        return ['first_user_id' => $result->get('users')->first()->id];
    }, as: 'meta')
    ->snapshot();
