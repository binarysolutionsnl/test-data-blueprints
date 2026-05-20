<?php

namespace BinarySolutions\TestDataBlueprints\Tests\Feature;

use BinarySolutions\TestDataBlueprints\Support\NameNormalizer;
use BinarySolutions\TestDataBlueprints\Tests\TestCase;

final class NameNormalizerTest extends TestCase
{
    /**
     * @dataProvider nameProvider
     */
    public function test_to_file_base(string $input, string $expectedFile, string $expectedBp): void
    {
        $this->assertSame($expectedFile, NameNormalizer::toFileBase($input));
        $this->assertSame($expectedBp, NameNormalizer::toBlueprintName($input));
    }

    public static function nameProvider(): array
    {
        return [
            'simple pascal'          => ['Company',                'company',                   'company'],
            'two words pascal'       => ['SaasCompany',            'saas_company',              'saas-company'],
            'consecutive caps SaaS'  => ['SaaSCompany',            'saa_s_company',             'saa-s-company'],
            'three words'            => ['CompanyWithSubscription', 'company_with_subscription', 'company-with-subscription'],
            'already snake'          => ['saas_company',           'saas_company',              'saas-company'],
            'mixed separators'       => ['My-Blueprint_Name',      'my_blueprint_name',         'my-blueprint-name'],
        ];
    }
}
