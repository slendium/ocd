<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Schema\Types\DateTimeMutable;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class DateTimeMutableTest extends TestCase {

	public function test___construct_shouldNotThrow(): void {
		// Assert
		$this->expectNotToPerformAssertions();

		// Act
		$_ = new DateTimeMutable;
	}

}
