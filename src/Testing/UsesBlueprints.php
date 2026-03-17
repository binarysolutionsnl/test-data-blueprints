<?php

namespace BinarySolutions\TestDataBlueprints\Testing;

use BinarySolutions\TestDataBlueprints\Snapshots\SnapshotManager;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;

trait UsesBlueprints
{
    /** @param array<string,mixed> $params */
    protected function blueprint(string $name, array $params = []): BlueprintResult
    {
        return app(SnapshotManager::class)->get(app(), $name, $params);
    }

    protected function clearBlueprintSnapshots(): void
    {
        app(SnapshotManager::class)->clear();
    }
}
