<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Schema\Types\Int_;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Int_::class)]
final class Int_Test extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$expectedResult = 3;

		$result = new Int_(bytes: $expectedResult);

		$this->assertSame($expectedResult, $result->bytes);
		$this->assertFalse($result->isUnsigned);
	}

}
