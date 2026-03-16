<?php

namespace BinarySolutions\TestDataBlueprints\Tests\Feature;

use BinarySolutions\TestDataBlueprints\Facades\Blueprints;
use BinarySolutions\TestDataBlueprints\Support\RefResolver;
use BinarySolutions\TestDataBlueprints\Tests\TestCase;

final class EngineTest extends TestCase
{
    public function test_it_lists_and_runs_blueprints(): void
    {
        $list = Blueprints::list();
        $this->assertArrayHasKey('example:minimal', $list);

        $result = Blueprints::run($this->app, 'example:minimal', ['users' => 2]);

        $this->assertCount(2, $result->get('users'));
        $this->assertSame(1, $result->get('meta')['first_user_id']);
    }

    public function test_ref_resolver_supports_object_paths(): void
    {
        $result = \BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult::from([
            'company' => (object) ['id' => 123, 'name' => 'ACME'],
        ]);

        $this->assertSame(123, RefResolver::resolve('@company.id', $result));
        $this->assertSame('ACME', RefResolver::resolve('@company.name', $result));
        $this->assertSame('ACME', RefResolver::resolve('@company.name', $result));
    }
}
