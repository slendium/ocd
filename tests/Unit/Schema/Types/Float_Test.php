<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Schema\Types\Float_;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Float_::class)]
final class Float_Test extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$expectedResult = 3;

		$result = new Float_(bytes: $expectedResult);

		$this->assertSame($expectedResult, $result->bytes);
		$this->assertFalse($result->isUnsigned);
	}

}
