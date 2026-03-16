<?php

return [
    /**
     * Where blueprint definitions live (PHP files returning a Blueprint instance).
     */
    'paths' => [
        base_path('blueprints'),
    ],

    /**
     * File patterns to load.
     */
    'patterns' => [
        '*.php',
    ],

    /**
     * If true, repository caches loaded blueprints in-memory per process.
     */
    'cache_in_memory' => true,
];
