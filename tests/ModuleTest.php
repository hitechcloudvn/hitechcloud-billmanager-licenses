<?php

declare(strict_types=1);

namespace HiTechCloud\BillManager\Licenses\Tests;

use HiTechCloud\BillManager\Testing\ServiceModuleTestCase;

final class ModuleTest extends ServiceModuleTestCase
{
    protected function group(): string
    {
        return 'licenses';
    }

    protected function entry(): string
    {
        return dirname(__DIR__) . '/processing/pmhitechcloudlicenses';
    }
}
