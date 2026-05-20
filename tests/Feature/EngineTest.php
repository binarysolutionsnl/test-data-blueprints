<?php

namespace BinarySolutions\TestDataBlueprints\Tests\Feature;

use BinarySolutions\TestDataBlueprints\Facades\Blueprints;
use BinarySolutions\TestDataBlueprints\Support\RefResolver;
use BinarySolutions\TestDataBlueprints\Tests\TestCase;

final class EngineTest extends TestCase
{
    public function test_it_lists_all_bundled_blueprints(): void
    {
        $list = Blueprints::list();

        $this->assertArrayHasKey('example:minimal', $list);
        $this->assertArrayHasKey('base-company', $list);
        $this->assertArrayHasKey('company-with-subscription', $list);
    }

    public function test_it_runs_a_blueprint_and_returns_refs(): void
    {
        $result = Blueprints::run($this->app, 'example:minimal', ['users' => 2]);

        $this->assertCount(2, $result->get('users'));
        $this->assertSame(1, $result->get('meta')['first_user_id']);
    }

    public function test_ref_resolver_handles_object_property_paths(): void
    {
        $result = \BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult::from([
            'company' => (object) ['id' => 123, 'name' => 'ACME'],
        ]);

        $this->assertSame(123, RefResolver::resolve('@company.id', $result));
        $this->assertSame('ACME', RefResolver::resolve('@company.name', $result));
    }

    public function test_ref_resolver_handles_bracket_notation_on_arrays(): void
    {
        $result = \BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult::from([
            'users' => [['id' => 10], ['id' => 20]],
        ]);

        $this->assertSame(10, RefResolver::resolve('@users[0].id', $result));
        $this->assertSame(20, RefResolver::resolve('@users[1].id', $result));
    }

    public function test_ref_resolver_resolves_arrays_of_strings_recursively(): void
    {
        $result = \BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult::from([
            'company' => (object) ['id' => 7],
        ]);

        $resolved = RefResolver::resolve(['company_id' => '@company.id', 'name' => 'Literal'], $result);

        $this->assertSame(['company_id' => 7, 'name' => 'Literal'], $resolved);
    }
}
