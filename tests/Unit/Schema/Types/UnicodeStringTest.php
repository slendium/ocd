<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use Attribute;
use DateTime;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use Slendium\Ocd\Schema\Type;
use Slendium\Ocd\Schema\Types;
use Slendium\OcdTests\Common\MockStringable;
use Slendium\OcdTests\Common\TestCase\TypeTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Types\UnicodeString::class)]
#[CoversMethod(Type\EncodeException::class, 'forUnexpectedType')]
final class UnicodeStringTest extends TypeTestCase {

	#[Test]
	public function UnicodeString_shouldBeUsableAsParameterAttribute(): void {
		$this->assertClassHasAttributeFlag(Types\UnicodeString::class, Attribute::TARGET_PARAMETER);
	}

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$expectedCharacterLimit = 10;

		$result = new Types\UnicodeString(characterLimit: $expectedCharacterLimit);

		$this->assertSame(Type\StorageClass::String, $result->storageClass);
		$this->assertSame($expectedCharacterLimit, $result->characterLimit);
	}

	public static function encodeCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ null, '' ];
		yield [ '', '' ];
		yield [ '258a11b0-6db2-4315-b083-187f7ea83c5d', '258a11b0-6db2-4315-b083-187f7ea83c5d' ];
		yield [ 0.0, '0' ];
		yield [ 1.25, '1.25' ];
		yield [ -1, '-1' ];
		yield [ 0, '0' ];
		yield [ 1, '1' ];

		$stringableValue = 'fe8155b2-d97f-4811-826f-9ec9d2415e72';
		yield [ new MockStringable($stringableValue), $stringableValue ];
	}

	#[Test, DataProvider('encodeCases')]
	public function encode_shouldProduceExpectedResult(mixed $input, mixed $expectedResult): void {
		$sut = new Types\UnicodeString;

		$result = $sut->encode($input);

		$this->assertSame($expectedResult, $result);
	}

	public static function encodeExceptionCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ 'foo', 1 ];
		yield [ 100, 1 ];
		yield [ 9.75, 1 ];
		yield [ new MockStringable('foo'), 1 ];
		yield [ true, 900 ];
		yield [ false, 900 ];
		yield [ [ ], 900 ];
		yield [ new DateTime, 900 ];
	}

	/** @param int<1,max> $charLimit */
	#[Test, DataProvider('encodeExceptionCases')]
	public function encode_shouldReturnEncodeException(mixed $input, int $charLimit): void {
		$sut = new Types\UnicodeString(characterLimit: $charLimit);

		$result = $sut->encode($input);

		$this->assertInstanceOf(Type\EncodeException::class, $result);
	}

	public static function restoreCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ null, null ];
		yield [ true, null ];
		yield [ false, null ];
		yield [ [ ], null ];

		yield [ '', '' ];
		$stringValue = '7a7703ba-adf5-4cfa-b044-a0b8aa2054e0';
		yield [ $stringValue, $stringValue ];
		yield [ -1, '-1' ];
		yield [ 0, '0' ];
		yield [ 1, '1' ];
		yield [ 1.25, '1.25' ];

		$stringableValue = '575455c8-b281-42cf-a0fb-fa8b3c24d247';
		yield [ new MockStringable($stringableValue), $stringableValue ];
	}

	#[Test, DataProvider('restoreCases')]
	public function restoreValue_shouldReturnExpectedResult(mixed $input, mixed $expectedResult): void {
		// Act
		$result = Types\UnicodeString::restoreValue($input);

		// Assert
		$this->assertSame($expectedResult, $result);
	}

	#[Test, DataProvider('restoreCases')]
	public function restore_shouldReturnExpectedResult(mixed $input, mixed $expectedResult): void {
		$sut = new Types\UnicodeString;

		$result = $sut->restore($input);

		$this->assertSame($expectedResult, $result);
	}

	public static function isDefaultCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ null, false ];
		yield [ '', true ];
		yield [ 'edb6bed0-4260-459a-9e2c-19cafe07e344', false ];
	}

	#[Test, DataProvider('isDefaultCases')]
	public function isDefault_shouldReturnExpectedResult(mixed $input, bool $expectedResult): void {
		$sut = new Types\UnicodeString;

		$result = $sut->isDefault($input);

		$this->assertSame($expectedResult, $result);
	}

	#[Test]
	public function getDefault_shouldReturnEmptyString(): void {
		$sut = new Types\UnicodeString;

		$result = $sut->getDefault();

		$this->assertSame('', $result);
	}

}
