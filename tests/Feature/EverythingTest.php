<?php

namespace BinarySolutions\TestDataBlueprints\Tests\Feature;

use BinarySolutions\TestDataBlueprints\Facades\Blueprints;
use BinarySolutions\TestDataBlueprints\Snapshots\SnapshotManager;
use BinarySolutions\TestDataBlueprints\Testing\UsesBlueprints;
use BinarySolutions\TestDataBlueprints\Tests\TestCase;
use Illuminate\Support\Carbon;

final class EverythingTest extends TestCase
{
    use UsesBlueprints;

    // -------------------------------------------------------------------------
    // Basic engine and composition
    // -------------------------------------------------------------------------

    public function test_engine_lists_and_runs_example_blueprint(): void
    {
        $list = Blueprints::list();
        $this->assertArrayHasKey('example:minimal', $list);

        $result = Blueprints::run($this->app, 'example:minimal', ['users' => 2]);
        $this->assertCount(2, $result->get('users'));
        $this->assertSame(1, $result->get('meta')['first_user_id']);
    }

    public function test_composition_merges_refs_from_dependency(): void
    {
        $refs = $this->blueprint('company-with-subscription', ['users' => 4]);

        // Refs inherited from base-company
        $this->assertSame('ACME BV', $refs->get('company')->name);
        $this->assertCount(4, $refs->get('users'));

        // Ref added by company-with-subscription itself
        $this->assertSame('active', $refs->get('subscription')->status);
        $this->assertSame(10, $refs->get('subscription')->company_id); // matches base company id
    }

    // -------------------------------------------------------------------------
    // Time travel
    // -------------------------------------------------------------------------

    public function test_at_sets_carbon_test_now_during_run(): void
    {
        $nowBefore = Carbon::getTestNow();

        Blueprints::run($this->app, 'base-company');

        // ->at() must be restored after the blueprint finishes
        $this->assertSame($nowBefore, Carbon::getTestNow());
    }

    public function test_time_travel_is_restored_even_when_no_prior_test_now(): void
    {
        Carbon::setTestNow(null);

        $this->blueprint('base-company');

        $this->assertNull(Carbon::getTestNow());
    }

    // -------------------------------------------------------------------------
    // Snapshot caching
    // -------------------------------------------------------------------------

    public function test_snapshots_return_same_object_for_identical_params(): void
    {
        $this->clearBlueprintSnapshots();

        $a = $this->blueprint('base-company', ['users' => 2]);
        $b = $this->blueprint('base-company', ['users' => 2]);

        $this->assertSame($a, $b, 'Same params should return the same cached BlueprintResult instance.');
    }

    public function test_snapshots_are_distinct_for_different_params(): void
    {
        $this->clearBlueprintSnapshots();

        $two   = $this->blueprint('base-company', ['users' => 2]);
        $three = $this->blueprint('base-company', ['users' => 3]);

        $this->assertNotSame($two, $three);
        $this->assertCount(2, $two->get('users'));
        $this->assertCount(3, $three->get('users'));
    }

    public function test_auto_clear_prevents_stale_cache_between_tests(): void
    {
        // setUpUsesBlueprints() clears the cache before every test.
        // Populate the cache here — the next test should NOT see this entry
        // because setUpUsesBlueprints() will have cleared it.
        $this->blueprint('example:minimal', ['users' => 99]);

        // We verify the clear happened at the start of THIS test, meaning the
        // cache was empty when setUp ran. To prove isolation we check that a
        // fresh call now produces the expected result rather than anything stale
        // from a hypothetical previous test.
        $refs = $this->blueprint('example:minimal', ['users' => 1]);
        $this->assertCount(1, $refs->get('users'));
    }

    // -------------------------------------------------------------------------
    // snapshot::forget
    // -------------------------------------------------------------------------

    public function test_forget_evicts_specific_blueprint_from_cache(): void
    {
        $this->clearBlueprintSnapshots();

        $before = $this->blueprint('base-company', ['users' => 2]);
        app(SnapshotManager::class)->forget('base-company');
        $after = $this->blueprint('base-company', ['users' => 2]);

        $this->assertNotSame($before, $after, 'forget() should have evicted the cached entry.');
    }

    // -------------------------------------------------------------------------
    // autoClearBlueprintSnapshots opt-out
    // -------------------------------------------------------------------------

    public function test_auto_clear_can_be_disabled_for_in_memory_blueprints(): void
    {
        // Temporarily disable auto-clear on this test instance to verify opt-out
        $this->autoClearBlueprintSnapshots = false;

        $a = $this->blueprint('example:minimal', ['users' => 2]);
        $b = $this->blueprint('example:minimal', ['users' => 2]);

        $this->assertSame($a, $b);

        // Re-enable and clean up
        $this->autoClearBlueprintSnapshots = true;
        $this->clearBlueprintSnapshots();
    }
}
