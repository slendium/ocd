<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Schema\Types\UnsignedFloat;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(UnsignedFloat::class)]
final class UnsignedFloatTest extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$expectedResult = 5;

		$result = new UnsignedFloat(bytes: $expectedResult);

		$this->assertSame($expectedResult, $result->bytes);
		$this->assertTrue($result->isUnsigned);
	}

}
