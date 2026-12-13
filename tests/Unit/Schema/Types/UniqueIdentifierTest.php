<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use Attribute;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use Slendium\Ocd\Entity\UniqueIdentifier;
use Slendium\Ocd\Schema\Type;
use Slendium\Ocd\Schema\Types;
use Slendium\OcdTests\Common\MockStringable;
use Slendium\OcdTests\Common\TestCase\TypeTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Types\UniqueIdentifier::class)]
final class UniqueIdentifierTest extends TypeTestCase {

	#[Test]
	public function UniqueIdentifier_shouldBeUsableAsParameterAttribute(): void {
		$this->assertClassHasAttributeFlag(Types\UniqueIdentifier::class, Attribute::TARGET_PARAMETER);
	}

	#[Test]
	public function __construct_shouldProduceExpectedType(): void {
		// Act
		$result = new Types\UniqueIdentifier;

		// Assert
		$this->assertSame(UniqueIdentifier::class, $result->storageClass);
	}

	public static function encodeCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ null ];
		yield [ 0 ];
		yield [ 0.0 ];
		yield [ '' ];
		yield [ 'foo' ];
		yield [ new MockStringable('foo') ];
		yield [ [ ] ];
	}

	#[Test, DataProvider('encodeCases')]
	public function encode_shouldAlwaysProduceValuelessPlaceholder(mixed $input): void {
		// Arrange
		$sut = new Types\UniqueIdentifier;

		// Act + Assert
		$this->assertFalse($sut->encode($input)->hasValue);
	}

	public static function restoreCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ '', new UniqueIdentifier('') ];
		yield [ 'foo', new UniqueIdentifier('foo') ];
		yield [ 1, new UniqueIdentifier('1') ];
		$instance = new UniqueIdentifier('bar');
		yield [ $instance, $instance ];
		yield [ null, null ];
		yield [ 1.0, null ];
	}

	#[Test, DataProvider('restoreCases')]
	public function restore_shouldProduceExpectedResult(mixed $input, ?UniqueIdentifier $expectedResult): void {
		// Arrange
		$sut = new Types\UniqueIdentifier;

		// Act + Assert
		$this->assertEquals($expectedResult, $sut->restore($input));
	}

	#[Test]
	public function restore_shouldPreserveStringable(): void {
		$stringable = new MockStringable('foo');
		$sut = new Types\UniqueIdentifier;

		$result = $sut->restore($stringable);

		$this->assertInstanceOf(UniqueIdentifier::class, $result);
		$this->assertSame($stringable, $result->backingValue);
	}

}
