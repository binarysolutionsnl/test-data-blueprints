<?php

use BinarySolutions\TestDataBlueprints\Fluent\Blueprint;

return Blueprint::define('example:minimal')
    ->tap(function ($ctx, $result) {
        return collect(range(1, (int) $ctx->param('users', 3)))
            ->map(fn ($i) => (object) ['id' => $i, 'role' => 'user']);
    }, as: 'users')
    ->tap(function ($ctx, $result) {
        return ['first_user_id' => $result->get('users')->first()->id];
    }, as: 'meta');
