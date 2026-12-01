<?php

namespace Slendium\OcdTests\Unit\Schema\Field;

use SortDirection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Schema\Field\Indexed;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Indexed::class)]
final class IndexedTest extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow_whenArgumentsOmitted(): void {
		$result = new Indexed;

		$this->assertNull($result->direction);
	}

	#[Test]
	public function __construct_shouldNotThrow_whenArgumentGiven(): void {
		$expectedResult = SortDirection::Ascending;

		$result = new Indexed(direction: $expectedResult)->direction;

		$this->assertSame($expectedResult, $result);
	}

}
