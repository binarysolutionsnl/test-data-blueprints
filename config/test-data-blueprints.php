<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Blueprint scan paths
    |--------------------------------------------------------------------------
    |
    | Directories the FileBlueprintRepository will scan for blueprint files.
    | You can add multiple paths, e.g. for package-level blueprints alongside
    | application blueprints.
    |
    | Convention: keep blueprints in database/blueprints/ so they sit alongside
    | migrations, factories, and seeders — all database-layer concerns together.
    |
    */

    'paths' => [
        base_path('database/blueprints'),
    ],

    /*
    |--------------------------------------------------------------------------
    | File patterns
    |--------------------------------------------------------------------------
    |
    | Glob patterns applied inside each path. The default picks up all PHP
    | files. Narrow this if you use the directory for other purposes.
    |
    */

    'patterns' => [
        '*.php',
    ],

    /*
    |--------------------------------------------------------------------------
    | In-memory blueprint cache
    |--------------------------------------------------------------------------
    |
    | When true, each blueprint file is required once per process and the
    | resulting Blueprint instance is cached in memory. Disable only if you
    | are dynamically modifying blueprint files during a long-running process
    | (unusual in test suites).
    |
    */

    'cache_in_memory' => true,

];
