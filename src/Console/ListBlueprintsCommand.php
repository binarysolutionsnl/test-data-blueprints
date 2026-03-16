<?php

namespace BinarySolutions\TestDataBlueprints\Console;

use BinarySolutions\TestDataBlueprints\BlueprintEngine;
use Illuminate\Console\Command;

final class ListBlueprintsCommand extends Command
{
    protected $signature = 'blueprints:list';
    protected $description = 'List available test-data blueprints';

    public function handle(BlueprintEngine $engine): int
    {
        $rows = [];
        foreach ($engine->list() as $name => $bp) {
            $rows[] = [$name, get_class($bp)];
        }

        $this->table(['Name', 'Class'], $rows);

        return self::SUCCESS;
    }
}
