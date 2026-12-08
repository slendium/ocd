<?php

namespace Slendium\OcdTests\Unit\Schema\Type;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;

use Slendium\Ocd\Schema\Type\EncodeException;
use Slendium\OcdTests\Common\TestCase\ExceptionTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(EncodeException::class)]
final class EncodeExceptionTest extends ExceptionTestCase {

	#[Test]
	public function __construct_shouldSupportDefaultArguments(): void {
		$this->assertDefaultConstructorAccessible(EncodeException::class);
	}

}
