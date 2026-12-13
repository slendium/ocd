<?php

namespace Slendium\OcdTests\Common\TestCase;

use Attribute;
use ReflectionClass;

use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Common\Attributes;
use Slendium\Ocd\Schema\Type;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
abstract class TypeTestCase extends TestCase {

	/**
	 * @param class-string $class
	 * @param Attribute::TARGET_* $flag
	 */
	protected final function assertClassHasAttributeFlag(string $class, int $flag): void {
		$attr = Attributes::getFirstInstance(new ReflectionClass($class), Attribute::class);

		$this->assertInstanceOf(Attribute::class, $attr);
		$this->assertTrue(!!($attr->flags & $flag));
	}

}
