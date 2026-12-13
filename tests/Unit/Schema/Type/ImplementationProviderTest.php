<?php

namespace Slendium\OcdTests\Unit\Schema\Type;

use Attribute;
use ReflectionClass;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Schema\Type;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Type\ImplementationProvider::class)]
final class ImplementationProviderTest extends TestCase {

	#[Test]
	public function ImplementationProvider_shouldHaveExpectedAttributeFlags(): void {
		$attrs = new ReflectionClass(Type\ImplementationProvider::class)->getAttributes(Attribute::class);

		$result = $attrs[0]->newInstance();

		$this->assertSame(Attribute::TARGET_CLASS, $result->flags & ~0);
	}

	#[Test]
	public function __construct_shouldTurnClosureIntoType(): void {
		$type = $this->createStub(Type::class);

		$result = new Type\ImplementationProvider(static fn() => $type);

		$this->assertSame($type, $result->implementation);
	}

	#[Test]
	public function __construct_shouldKeepTypeAsIs(): void {
		$type = $this->createStub(Type::class);

		$result = new Type\ImplementationProvider($type);

		$this->assertSame($type, $result->implementation);
	}

}
