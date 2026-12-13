<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use Attribute;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use Slendium\Ocd\Schema\Type;
use Slendium\Ocd\Schema\Types;
use Slendium\OcdTests\Common\TestCase\TypeTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class Float_Test extends TypeTestCase {

	public static function classCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ Types\Float32::class ];
		yield [ Types\Float64::class ];
	}

	/** @param class-string<Types\BaseFloat> $class */
	#[Test, DataProvider('classCases')]
	public function Float__shouldBeUsableAsParameterAttribute(string $class): void {
		$this->assertClassHasAttributeFlag($class, Attribute::TARGET_PARAMETER);
	}

	/** @param class-string<Types\BaseFloat> $class */
	#[Test, DataProvider('classCases')]
	public function __construct_shouldProduceTypeWithExpectedFloatBehavior(string $class): void {
		// Act
		$sut = new $class;

		// Assert (defaults)
		$this->assertSame(Type\StorageClass::Float, $sut->storageClass);
		$default = $sut->getDefault();
		$this->assertSame(0.0, $default);
		$this->assertTrue($sut->isDefault($default));
		$this->assertFalse($sut->isDefault(0));
		$this->assertFalse($sut->isDefault(null));
		$this->assertFalse($sut->isDefault('0.0'));
		// Assert (encode => float)
		$this->assertSame(0.0, $sut->encode(null));
		$this->assertSame(0.0, $sut->encode(0));
		$this->assertSame(0.0, $sut->encode(0.0));
		$this->assertSame(0.0, $sut->encode('0'));
		$this->assertSame(0.0, $sut->encode('0.0'));
		$this->assertSame(1.0, $sut->encode(1));
		$this->assertSame(1.0, $sut->encode(1.0));
		$this->assertSame(1.0, $sut->encode('1'));
		$this->assertSame(1.0, $sut->encode('1.0'));
		$this->assertSame(-1.0, $sut->encode(-1));
		$this->assertSame(-1.0, $sut->encode(-1.0));
		$this->assertSame(-1.0, $sut->encode('-1'));
		$this->assertSame(-1.0, $sut->encode('-1.0'));
		// Assert (encode => error)
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode(NAN));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode(INF));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode(''));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode([ ]));
		// Assert (restore => float)
		$this->assertSame(0.0, $sut->restore(0));
		$this->assertSame(0.0, $sut->restore(0.0));
		$this->assertSame(0.0, $sut->restore('0'));
		$this->assertSame(0.0, $sut->restore('0.0'));
		$this->assertSame(1.0, $sut->restore(1));
		$this->assertSame(1.0, $sut->restore(1.0));
		$this->assertSame(1.0, $sut->restore('1'));
		$this->assertSame(1.0, $sut->restore('1.0'));
		$this->assertSame(-1.0, $sut->restore(-1));
		$this->assertSame(-1.0, $sut->restore(-1.0));
		$this->assertSame(-1.0, $sut->restore('-1'));
		$this->assertSame(-1.0, $sut->restore('-1.0'));
		// Assert (restore => null)
		$this->assertNull($sut->restore(''));
		$this->assertNull($sut->restore(null));
	}

	#[Test]
	public function encode_shouldProduceExpectedResult_whenValueAtOrBeyondRange(): void {
		$sut = new Types\Float32;

		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode(-4e39));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode(4e39));
		$this->assertSame(Types\Float32::minimum(), $sut->encode(Types\Float32::minimum()));
		$this->assertSame(Types\Float32::maximum(), $sut->encode(Types\Float32::maximum()));
	}

}
