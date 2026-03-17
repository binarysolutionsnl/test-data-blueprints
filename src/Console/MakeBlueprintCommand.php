<?php

namespace BinarySolutions\TestDataBlueprints\Console;

use BinarySolutions\TestDataBlueprints\Support\NameNormalizer;
use Illuminate\Console\Command;

final class MakeBlueprintCommand extends Command
{
    protected $signature = 'make:blueprint {name : Class-like name e.g. SaaSCompany} {--force : Overwrite existing file}';
    protected $description = 'Generate a blueprint file in ./blueprints';

    public function handle(): int
    {
        $input = (string) $this->argument('name');

        $fileBase = NameNormalizer::toFileBase($input);
        $bpName = NameNormalizer::toBlueprintName($input);

        $dir = base_path('blueprints');
        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $file = $dir . DIRECTORY_SEPARATOR . $fileBase . '.php';

        if (file_exists($file) && ! $this->option('force')) {
            $this->error("Blueprint already exists: {$file} (use --force to overwrite)");
            return self::FAILURE;
        }

        $stub = <<<PHP
<?php

use BinarySolutions\\TestDataBlueprints\\Fluent\\Blueprint;

// Tip: build datasets with ->create() and store refs with 'as'.
// Use '@ref' tokens to link records (e.g. ->for('@company')).

return Blueprint::define('{$bpName}')
    ->create(/* \\App\\Models\\Something::factory() */, as: 'something')
    ->snapshot();
PHP;

        file_put_contents($file, $stub . PHP_EOL);

        $this->info("Created blueprint: {$file}");
        $this->line("Blueprint name: {$bpName}");
        return self::SUCCESS;
    }
}
