<?php

namespace BinarySolutions\TestDataBlueprints\Console;

use BinarySolutions\TestDataBlueprints\BlueprintEngine;
use Illuminate\Console\Command;

final class RunBlueprintCommand extends Command
{
    protected $signature = 'blueprints:run
                            {name : Name of the blueprint to run}
                            {--param=* : Key=Value runtime parameters (e.g. --param=users=5)}
                            {--force : Skip the non-local environment confirmation prompt}';

    protected $description = 'Run a blueprint and display its resulting refs';

    public function handle(BlueprintEngine $engine): int
    {
        $env = $this->laravel->environment();

        if (! $this->laravel->environment('local', 'testing') && ! $this->option('force')) {
            $this->warn("⚠  You are running in the [{$env}] environment.");
            $this->warn('   This command will write data to your current database connection.');

            if (! $this->confirm('Do you want to continue?', false)) {
                $this->line('Aborted.');
                return self::FAILURE;
            }
        }

        $name   = (string) $this->argument('name');
        $params = [];

        foreach ((array) $this->option('param') as $pair) {
            if (! str_contains($pair, '=')) {
                $this->error("Invalid --param value '{$pair}'. Expected format: key=value");
                return self::FAILURE;
            }
            [$k, $v] = explode('=', $pair, 2);
            $params[trim($k)] = trim($v);
        }

        $this->line("Running blueprint <info>{$name}</info> in [{$env}]...");

        $result = $engine->run($this->laravel, $name, $params);

        $this->info('Refs:');
        foreach ($result->all() as $key => $value) {
            $display = match (true) {
                is_object($value)                => get_class($value),
                is_array($value)                 => 'array(' . count($value) . ')',
                $value instanceof \Countable     => get_class($value) . '(' . count($value) . ')',
                default                          => json_encode($value),
            };
            $this->line("  <comment>{$key}</comment>: {$display}");
        }

        return self::SUCCESS;
    }
}
