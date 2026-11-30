<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Schema\Types\UnsignedInt;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(UnsignedInt::class)]
final class UnsignedIntTest extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$expectedResult = 5;

		$result = new UnsignedInt(bytes: $expectedResult);

		$this->assertSame($expectedResult, $result->bytes);
		$this->assertTrue($result->isUnsigned);
	}

}
