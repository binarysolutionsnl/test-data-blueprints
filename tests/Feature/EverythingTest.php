<?php

namespace BinarySolutions\TestDataBlueprints\Tests\Feature;

use BinarySolutions\TestDataBlueprints\Facades\Blueprints;
use BinarySolutions\TestDataBlueprints\Support\RefResolver;
use BinarySolutions\TestDataBlueprints\Testing\UsesBlueprints;
use BinarySolutions\TestDataBlueprints\Tests\TestCase;
use Illuminate\Support\Carbon;

final class EverythingTest extends TestCase
{
    use UsesBlueprints;

    public function test_engine_lists_and_runs(): void
    {
        $list = Blueprints::list();
        $this->assertArrayHasKey('example:minimal', $list);

        $result = Blueprints::run($this->app, 'example:minimal', ['users' => 2]);
        $this->assertCount(2, $result->get('users'));
        $this->assertSame(1, $result->get('meta')['first_user_id']);
    }

    public function test_ref_resolver_brackets_and_dots(): void
    {
        $result = \BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult::from([
            'company' => (object) ['id' => 123, 'name' => 'ACME'],
            'users' => [
                ['id' => 1],
                ['id' => 2],
            ],
        ]);

        $this->assertSame(123, RefResolver::resolve('@company.id', $result));
        $this->assertSame('ACME', RefResolver::resolve('@company.name', $result));
        $this->assertSame(2, RefResolver::resolve('@users[1].id', $result));
    }

    public function test_composition_merges_refs(): void
    {
        $refs = $this->blueprint('company-with-subscription', ['users' => 4]);

        $this->assertSame('ACME BV', $refs->get('company')->name);
        $this->assertCount(4, $refs->get('users'));
        $this->assertSame('active', $refs->get('subscription')->status);
    }

    public function test_time_travel_is_restored(): void
    {
        $this->assertNull(Carbon::getTestNow());

        $refs = $this->blueprint('base-company');

        $this->assertNull(Carbon::getTestNow());
        $this->assertSame(10, $refs->get('company')->id);
    }

    public function test_snapshots_cache_by_params(): void
    {
        $this->clearBlueprintSnapshots();

        $a = $this->blueprint('base-company', ['users' => 2]);
        $b = $this->blueprint('base-company', ['users' => 2]);
        $c = $this->blueprint('base-company', ['users' => 3]);

        $this->assertSame($a, $b);
        $this->assertNotSame($a, $c);

        $this->assertCount(2, $a->get('users'));
        $this->assertCount(3, $c->get('users'));
    }
}
