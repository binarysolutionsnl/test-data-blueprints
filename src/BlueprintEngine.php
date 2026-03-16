<?php

namespace BinarySolutions\TestDataBlueprints;

use BinarySolutions\TestDataBlueprints\Contracts\BlueprintRepository;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintContext;
use BinarySolutions\TestDataBlueprints\Runtime\BlueprintResult;
use Illuminate\Contracts\Container\Container;

final class BlueprintEngine
{
    public function __construct(
        private readonly BlueprintRepository $repository
    ) {}

    /**
     * @param array<string,mixed> $params
     */
    public function run(Container $container, string $blueprintName, array $params = []): BlueprintResult
    {
        $bp = $this->repository->get($blueprintName);
        $ctx = new BlueprintContext($container, $params);

        return $bp->run($ctx);
    }

    /** @return array<string,\BinarySolutions\TestDataBlueprints\Contracts\Blueprint> */
    public function list(): array
    {
        return $this->repository->all();
    }
}
