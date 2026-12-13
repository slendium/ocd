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
final class _Int_Test extends TypeTestCase {

	public static function classCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ Types\Int8::class ];
		yield [ Types\Int16::class ];
		yield [ Types\Int32::class ];
		yield [ Types\Int64::class ];
		yield [ Types\UInt8::class ];
		yield [ Types\UInt16::class ];
		yield [ Types\UInt32::class ];
	}

	/** @param class-string<Types\BaseInt> $class */
	#[Test, DataProvider('classCases')]
	public function Int__shouldBeUsableAsParameterAttribute(string $class): void {
		$this->assertClassHasAttributeFlag($class, Attribute::TARGET_PARAMETER);
	}

	/** @param class-string<Types\BaseInt> $class */
	#[Test, DataProvider('classCases')]
	public function __construct_shouldProduceTypeWithExpectedIntBehavior(string $class): void {
		// Act
		$sut = new $class;

		// Assert (defaults)
		$this->assertSame(Type\StorageClass::Int, $sut->storageClass);
		$default = $sut->getDefault();
		$this->assertSame(0, $default);
		$this->assertTrue($sut->isDefault($default));
		$this->assertFalse($sut->isDefault(0.0));
		$this->assertFalse($sut->isDefault(null));
		$this->assertFalse($sut->isDefault('0'));
		// Assert (encode => int)
		$this->assertSame(0, $sut->encode(null));
		$this->assertSame(0, $sut->encode(0));
		$this->assertSame(0, $sut->encode(0.0));
		$this->assertSame(0, $sut->encode('0'));
		$this->assertSame(0, $sut->encode('0.0'));
		$this->assertSame(1, $sut->encode(1));
		$this->assertSame(1, $sut->encode(1.0));
		$this->assertSame(1, $sut->encode('1'));
		$this->assertSame(1, $sut->encode('1.0'));
		// Assert (encode => error)
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode(NAN));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode(INF));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode(''));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode([ ]));
		// Assert (restore => int)
		$this->assertSame(0, $sut->restore(0));
		$this->assertSame(0, $sut->restore(0.0));
		$this->assertSame(0, $sut->restore('0'));
		$this->assertSame(0, $sut->restore('0.0'));
		$this->assertSame(1, $sut->restore(1));
		$this->assertSame(1, $sut->restore(1.0));
		$this->assertSame(1, $sut->restore('1'));
		$this->assertSame(1, $sut->restore('1.0'));
		// Assert (restore => null)
		$this->assertNull($sut->restore(''));
		$this->assertNull($sut->restore(null));
	}

	public static function rangedCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ Types\Int8::class, Types\Int8::MINIMUM, Types\Int8::MAXIMUM ];
		yield [ Types\Int16::class, Types\Int16::MINIMUM, Types\Int16::MAXIMUM ];
		yield [ Types\Int32::class, Types\Int32::MINIMUM, Types\Int32::MAXIMUM ];
		yield [ Types\UInt8::class, Types\UInt8::MINIMUM, Types\UInt8::MAXIMUM ];
		yield [ Types\UInt16::class, Types\UInt16::MINIMUM, Types\UInt16::MAXIMUM ];
		yield [ Types\UInt32::class, Types\UInt32::MINIMUM, Types\UInt32::MAXIMUM ];
	}

	/** @param class-string<Types\BaseInt> $class */
	#[Test, DataProvider('rangedCases')]
	public function encode_shouldProduceExpectedResult_whenValueAtOrBeyondRange(string $class, int $min, int $max): void {
		$sut = new $class;

		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode($min - 1));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode($max + 1));
		$this->assertSame($min, $sut->encode($min));
		$this->assertSame($max, $sut->encode($max));
	}

	public static function isUnsignedCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ Types\Int8::class, false ];
		yield [ Types\Int16::class, false ];
		yield [ Types\Int32::class, false ];
		yield [ Types\Int64::class, false ];
		yield [ Types\UInt8::class, true ];
		yield [ Types\UInt16::class, true ];
		yield [ Types\UInt32::class, true ];
	}

	/** @param class-string<Types\BaseInt> $class */
	#[Test, DataProvider('isUnsignedCases')]
	public function isUnsigned_shouldReportExpectedValue(string $class, bool $isUnsigned): void {
		$sut = new $class;

		$this->assertSame($isUnsigned, $sut->isUnsigned);
	}

}
