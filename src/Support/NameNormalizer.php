<?php

namespace BinarySolutions\TestDataBlueprints\Support;

use Illuminate\Support\Str;

final class NameNormalizer
{
    /**
     * Convert a class-like name to a snake_case file base.
     *
     * Examples:
     *   SaaSCompany        → saas_company
     *   CompanyWithSubscription → company_with_subscription
     *   MyVATReport        → my_vat_report
     */
    public static function toFileBase(string $input): string
    {
        // Str::snake handles consecutive uppercase sequences correctly
        // e.g. SaaSCompany → saas_company, MyVATReport → my_vat_report
        return strtolower(Str::snake(trim($input)));
    }

    /**
     * Convert a class-like name to a kebab-case blueprint name.
     *
     * Examples:
     *   SaaSCompany        → saas-company
     *   CompanyWithSubscription → company-with-subscription
     */
    public static function toBlueprintName(string $input): string
    {
        return str_replace('_', '-', self::toFileBase($input));
    }
}
