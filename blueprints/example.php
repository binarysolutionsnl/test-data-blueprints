<?php

use BinarySolutions\TestDataBlueprints\Fluent\Blueprint;

return Blueprint::define('example:minimal')
    ->tap(function ($ctx, $result) {
        $users = collect(range(1, (int) $ctx->param('users', 3)))
            ->map(fn ($i) => (object) ['id' => $i]);

        return $users;
    }, as: 'users')
    ->tap(function ($ctx, $result) {
        // Demonstrate token resolution: '@users.0.id'
        // Note: For a collection, token resolution will typically be used with toArray(),
        // but this keeps the example lightweight.
        return [
            'first_user_id' => $result->get('users')->first()->id,
        ];
    }, as: 'meta');
