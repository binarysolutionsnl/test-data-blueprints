<?php

/**
 * company-with-subscription — composes base-company and adds a subscription ref.
 *
 * Demonstrates ->use() composition: all refs from 'base-company' (company, users)
 * are available before this blueprint's own steps run.
 *
 * The @ref token '@company' in the tap() callback resolves to the company object
 * imported from base-company.
 *
 * Both blueprints are in-memory (no DB), so ->snapshot() is safe here.
 */

use BinarySolutions\TestDataBlueprints\Fluent\Blueprint;

return Blueprint::define('company-with-subscription')
    ->use('base-company')
    ->tap(function ($ctx, $result) {
        return (object) [
            'id'         => 99,
            'company_id' => $result->get('company')->id,
            'status'     => 'active',
        ];
    }, as: 'subscription')
    ->snapshot(); // safe: composed from in-memory blueprints only
