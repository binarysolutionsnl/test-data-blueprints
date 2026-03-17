<?php

use BinarySolutions\TestDataBlueprints\Fluent\Blueprint;

return Blueprint::define('company-with-subscription')
    ->use('base-company')
    ->tap(function ($ctx, $result) {
        return (object) ['id' => 99, 'company_id' => $result->get('company')->id, 'status' => 'active'];
    }, as: 'subscription')
    ->snapshot();
