<?php

namespace Slendium\OcdTests\Unit\Schema;

use PHPUnit\Framework\Attributes\Test;

use Slendium\Ocd\Schema\DefinitionException;
use Slendium\OcdTests\Common\TestCase\ExceptionTestCase;

use Slendium\Ocd\Schema\TypeException;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class TypeExceptionTest extends ExceptionTestCase {

	#[Test]
	public function __construct_shouldSupportDefaultArguments(): void {
		$this->assertDefaultConstructorAccessible(TypeException::class);
	}

}
