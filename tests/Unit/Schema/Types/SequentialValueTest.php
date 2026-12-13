<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use Attribute;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use Slendium\Ocd\Entity\SequentialValue;
use Slendium\Ocd\Schema\Type;
use Slendium\Ocd\Schema\Types;
use Slendium\OcdTests\Common\TestCase\TypeTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Types\SequentialValue::class)]
final class SequentialValueTest extends TypeTestCase {

	#[Test]
	public function SequentialValue_shouldBeUsableAsParameterAttribute(): void {
		$this->assertClassHasAttributeFlag(Types\SequentialValue::class, Attribute::TARGET_PARAMETER);
	}

	#[Test]
	public function __construct_shouldProduceExpectedType(): void {
		// Act
		$result = new Types\SequentialValue;

		// Assert
		$this->assertSame(SequentialValue::class, $result->storageClass);
	}

	#[Test]
	public function encode_shouldAlwaysProduceValuelessPlaceholder(): void {
		// Arrange
		$sut = new Types\SequentialValue;

		// Act + Assert
		$this->assertFalse($sut->encode(null)->hasValue);
		$this->assertFalse($sut->encode(0)->hasValue);
		$this->assertFalse($sut->encode(1)->hasValue);
		$this->assertFalse($sut->encode(0.0)->hasValue);
		$this->assertFalse($sut->encode(1.0)->hasValue);
		$this->assertFalse($sut->encode('')->hasValue);
		$this->assertFalse($sut->encode('0')->hasValue);
		$this->assertFalse($sut->encode('1')->hasValue);
		$this->assertFalse($sut->encode('0.0')->hasValue);
		$this->assertFalse($sut->encode('1.0')->hasValue);
	}

	public static function restoreCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ 0, null ];
		yield [ 1, new SequentialValue(1) ];
		yield [ 0.0, null ];
		yield [ 0.9999, null ];
		yield [ 1.5, new SequentialValue(1) ];
		yield [ '0', null ];
		yield [ '0.0', null ];
		yield [ '0.99999', null ];
		yield [ '1', new SequentialValue(1) ];
		yield [ '1.0', new SequentialValue(1) ];
	}

	#[Test, DataProvider('restoreCases')]
	public function restore_shouldProduceExpectedResult(mixed $input, ?SequentialValue $expectedResult): void {
		$sut = new Types\SequentialValue;

		$result = $sut->restore($input);

		$this->assertEquals($expectedResult, $result);
	}

}
