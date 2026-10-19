<?php

namespace Tests\Unit;

use App\Services\LandExtentConverter;
use PHPUnit\Framework\TestCase;

class LandExtentConverterTest extends TestCase
{
    public function test_to_perches_calculation(): void
    {
        // 1 Ac, 0 Rd, 9.5 Pc = 160 + 0 + 9.5 = 169.5
        $perches = LandExtentConverter::toPerches(1, 0, 9.5);
        $this->assertEquals(169.5, $perches);

        // 2 Ac, 1 Rd, 32.82 Pc = (2 * 160) + (1 * 40) + 32.82 = 320 + 40 + 32.82 = 392.82
        $hettimulla = LandExtentConverter::toPerches(2, 1, 32.82);
        $this->assertEquals(392.82, $hettimulla);
    }

    public function test_from_perches_conversion(): void
    {
        $breakdown = LandExtentConverter::fromPerches(169.5);
        $this->assertEquals(1, $breakdown['acs']);
        $this->assertEquals(0, $breakdown['rds']);
        $this->assertEquals(9.5, $breakdown['pcs']);
        $this->assertEquals('1A 0R 9.50P', $breakdown['formatted']);
    }
}
