# Laravel Test Data Blueprints

Reusable **scenario-based test datasets** for Laravel applications (beyond factories/seeders).

[![Latest Stable Version](https://poser.pugx.org/binarysolutions/test-data-blueprints/v)](https://packagist.org/packages/binarysolutions/test-data-blueprints)

## Install

```bash
composer require binarysolutions/test-data-blueprints --dev
```

Optionally publish config:

```bash
php artisan vendor:publish --tag=test-data-blueprints-config
```

## Define a Blueprint (PHP file)

Create `./blueprints/my_blueprint.php` that returns a Blueprint instance.

### Fluent DSL example

```php
<?php

use BinarySolutions\TestDataBlueprints\Fluent\Blueprint;
use App\Models\Company;
use App\Models\User;

return Blueprint::define('saas-company')
    ->create(Company::factory(), as: 'company')
    ->create(User::factory()->count(5)->for('@company'), as: 'users');
```

## Run

```bash
php artisan blueprints:list
php artisan blueprints:run saas-company
php artisan blueprints:run saas-company --param=users=10
```

## Token / Ref resolution

Any string that starts with `@` is treated as a ref token.

Examples:
- `@company` resolves to the previously created ref `company`
- `@company.id` resolves to property/attribute `id` on that ref

This is used automatically by the DSL for things like `->for('@company')`.


