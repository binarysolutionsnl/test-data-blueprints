<?php

use BinarySolutions\TestDataBlueprints\Fluent\Blueprint;

return Blueprint::define('base-company')
    ->at('2025-01-01')
    ->tap(function ($ctx, $result) {
        return (object) ['id' => 10, 'name' => 'ACME BV'];
    }, as: 'company')
    ->tap(function ($ctx, $result) {
        $n = (int) $ctx->param('users', 3);
        return collect(range(1, $n))->map(fn ($i) => (object) ['id' => $i, 'company_id' => $result->get('company')->id]);
    }, as: 'users')
    ->snapshot();
