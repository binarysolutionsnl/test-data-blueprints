<?php

namespace BinarySolutions\TestDataBlueprints\Console;

use BinarySolutions\TestDataBlueprints\BlueprintEngine;
use Illuminate\Console\Command;

final class RunBlueprintCommand extends Command
{
    protected $signature = 'blueprints:run {name} {--param=* : Key=Value pairs}';
    protected $description = 'Run a blueprint and output its refs';

    public function handle(BlueprintEngine $engine): int
    {
        $name = (string) $this->argument('name');

        $params = [];
        foreach ((array) $this->option('param') as $pair) {
            if (! str_contains($pair, '=')) {
                $this->error("Invalid --param value '{$pair}'. Use Key=Value.");
                return self::FAILURE;
            }
            [$k, $v] = explode('=', $pair, 2);
            $params[$k] = $v;
        }

        $result = $engine->run($this->laravel, $name, $params);

        $this->info("Refs:");
        foreach ($result->all() as $k => $v) {
            $this->line(" - {$k}: " . (is_object($v) ? get_class($v) : json_encode($v)));
        }

        return self::SUCCESS;
    }
}
