<?php

namespace BinarySolutions\TestDataBlueprints\Console;

use BinarySolutions\TestDataBlueprints\Support\NameNormalizer;
use Illuminate\Console\Command;

final class MakeBlueprintCommand extends Command
{
    protected $signature = 'make:blueprint
                            {name : PascalCase name, e.g. SaasCompany or CompanyWithSubscription}
                            {--force : Overwrite existing file}';

    protected $description = 'Generate a blueprint stub in database/blueprints/';

    public function handle(): int
    {
        $input    = (string) $this->argument('name');
        $fileBase = NameNormalizer::toFileBase($input);
        $bpName   = NameNormalizer::toBlueprintName($input);

        $dir = base_path('database/blueprints');

        if (! is_dir($dir) && ! mkdir($dir, 0755, true)) {
            $this->error("Could not create directory: {$dir}");
            return self::FAILURE;
        }

        $file = $dir . DIRECTORY_SEPARATOR . $fileBase . '.php';

        if (file_exists($file) && ! $this->option('force')) {
            $this->error("Blueprint already exists: {$file}");
            $this->line('Use --force to overwrite.');
            return self::FAILURE;
        }

        $stub = <<<PHP
<?php

use BinarySolutions\TestDataBlueprints\Fluent\Blueprint;

// Blueprint: {$bpName}
//
// Steps are executed in order. Each step stores its output under the given
// 'as' name, which can then be referenced by later steps using @ref tokens.
//
// ->create()  — calls factory->create(), writes to the database.
//               ⚠ Do NOT add ->snapshot() to blueprints that use ->create()
//               if your test suite uses RefreshDatabase.
//
// ->make()    — calls factory->make(), builds model instances without DB writes.
//               Safe to combine with ->snapshot() for fast in-memory blueprints.
//
// ->tap()     — arbitrary callable for computed values, pivots, or plain objects.
//
// @ref tokens — use '@refName' or '@refName.attribute' to reference earlier refs.
//
// Example:
//
//   return Blueprint::define('{$bpName}')
//       ->at('2025-01-01')
//       ->create(\\App\\Models\\Company::factory(), as: 'company')
//       ->create(\\App\\Models\\User::factory()->count(3), as: 'users', for: '@company')
//       ->create(\\App\\Models\\Subscription::factory()->active(), as: 'subscription', for: '@company');

return Blueprint::define('{$bpName}')
    ->create(/* \\App\\Models\\Something::factory() */, as: 'something');
PHP;

        file_put_contents($file, $stub . PHP_EOL);

        $this->info("Blueprint created: <comment>{$file}</comment>");
        $this->line("Blueprint name  : <comment>{$bpName}</comment>");
        $this->line('');
        $this->line('Use it in a test:');
        $this->line("  \$refs = \$this->blueprint('{$bpName}');");
        $this->line("  \$something = \$refs->get('something');");

        return self::SUCCESS;
    }
}
