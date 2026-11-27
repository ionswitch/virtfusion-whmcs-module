<?php

declare(strict_types=1);

namespace VirtFusionDirect\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use WHMCS\Module\Server\VirtFusionDirect\ConfigureService;

final class InitialOperatingSystemTest extends TestCase
{
    #[DataProvider('selections')]
    public function test_resolves_the_virt_fusion_template_id(array $params, ?int $expected): void
    {
        self::assertSame($expected, ConfigureService::resolveInitialOsId($params));
    }

    public static function selections(): iterable
    {
        $legacy = ['customfields' => ['Initial Operating System' => '17']];

        yield 'legacy custom field' => [$legacy, 17];
        yield 'configurable option' => [['configoptions' => ['Operating System' => 42]], 42];
        yield 'cart sub-option with display name' => [['configoptions' => ['Operating System' => '42|Debian 13']], 42];
        yield 'configurable option takes precedence' => [$legacy + ['configoptions' => ['Operating System' => '42']], 42];
        yield 'invalid option falls back' => [$legacy + ['configoptions' => ['Operating System' => 'Debian 13']], 17];
        yield 'missing selection' => [[], null];
        yield 'zero is not a template ID' => [['configoptions' => ['Operating System' => '0|Select OS']], null];
        yield 'decimal is not a template ID' => [['customfields' => ['Initial Operating System' => '17.5']], null];
        yield 'array is not a template ID' => [['configoptions' => ['Operating System' => [42]]], null];
        yield 'integer overflow does not become a template ID' => [['configoptions' => ['Operating System' => PHP_INT_MAX . '0']], null];
    }
}
