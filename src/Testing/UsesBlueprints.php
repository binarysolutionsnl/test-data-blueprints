<?php

namespace BinarySolutions\TestDataBlueprints\Testing;

use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;
use BinarySolutions\TestDataBlueprints\Snapshots\SnapshotManager;

/**
 * Provides blueprint access inside PHPUnit / Pest test classes.
 *
 * PHPUnit automatically calls setUp<TraitName>() before each test, so
 * setUpUsesBlueprints() clears the snapshot cache on every test run.
 * This prevents stale Eloquent model references when the test suite
 * uses RefreshDatabase (which rolls back transactions between tests).
 *
 * Usage in PHPUnit:
 *
 *   class MyTest extends TestCase
 *   {
 *       use UsesBlueprints;
 *
 *       public function test_it_works(): void
 *       {
 *           $refs = $this->blueprint('saas-company', ['users' => 3]);
 *           $this->assertCount(3, $refs->get('users'));
 *       }
 *   }
 *
 * Usage in Pest (in tests/Pest.php or a test file):
 *
 *   uses(UsesBlueprints::class)->in('Feature', 'Unit');
 *
 * Snapshot caching:
 *   By default, the snapshot cache is cleared before every test so that
 *   blueprints using ->create() work correctly with RefreshDatabase.
 *   If you are using only in-memory blueprints (->make() / ->tap()) and
 *   want the cache to persist across tests for performance, set:
 *
 *       protected bool $autoClearBlueprintSnapshots = false;
 */
trait UsesBlueprints
{
    /**
     * Whether the snapshot cache should be cleared before each test.
     * Set to false only when all blueprints used in the test class are
     * in-memory (no ->create() steps) and you want to reuse cached results.
     */
    protected bool $autoClearBlueprintSnapshots = true;

    /**
     * Called automatically by PHPUnit before each test (setUp<TraitName> convention).
     * Clears the snapshot cache so that each test starts with a clean slate,
     * preventing stale Eloquent model references after transaction rollbacks.
     */
    protected function setUpUsesBlueprints(): void
    {
        if ($this->autoClearBlueprintSnapshots) {
            app(SnapshotManager::class)->clear();
        }
    }

    /**
     * Run a blueprint and return its result.
     *
     * When the blueprint was defined with ->snapshot() AND $autoClearBlueprintSnapshots
     * is false, repeated calls with the same name+params return the cached result.
     * Otherwise, the blueprint runs fresh every time.
     *
     * @param  array<string, mixed>  $params  Runtime parameters passed to the blueprint
     */
    protected function blueprint(string $name, array $params = []): BlueprintResult
    {
        return app(SnapshotManager::class)->get(app(), $name, $params);
    }

    /**
     * Manually clear the snapshot cache mid-test if needed.
     * You should not need this under normal circumstances; it exists for
     * exceptional cases where a single test intentionally runs the same
     * blueprint twice and needs a fresh result the second time.
     */
    protected function clearBlueprintSnapshots(): void
    {
        app(SnapshotManager::class)->clear();
    }
}
