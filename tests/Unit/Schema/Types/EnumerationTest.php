<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use Attribute;
use BackedEnum;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use Slendium\Ocd\Schema\Type;
use Slendium\Ocd\Schema\Types\Enumeration;
use Slendium\OcdTests\Common\FakeEmptyBackedEnum;
use Slendium\OcdTests\Common\FakeIntBackedEnum;
use Slendium\OcdTests\Common\FakeStringBackedEnum;
use Slendium\OcdTests\Common\TestCase\TypeTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Enumeration::class)]
#[CoversMethod(Type\EncodeException::class, 'forUnexpectedType')]
final class EnumerationTest extends TypeTestCase {

	#[Test]
	public function Enumeration_shouldBeUsableAsParameterAttribute(): void {
		$this->assertClassHasAttributeFlag(Enumeration::class, Attribute::TARGET_PARAMETER);
	}

	public static function enumCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ FakeIntBackedEnum::class ];
		yield [ FakeStringBackedEnum::class ];
	}

	/** @param class-string<BackedEnum> $enumClass */
	#[Test, DataProvider('enumCases')]
	public function __construct_shouldNotThrow(string $enumClass): void {
		$result = new Enumeration(storageClass: $enumClass)->storageClass;

		$this->assertSame($enumClass, $result);
	}

	public static function encodeSuccessCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ FakeIntBackedEnum::class, FakeIntBackedEnum::Option1, FakeIntBackedEnum::Option1 ];
		yield [ FakeIntBackedEnum::class, 1, FakeIntBackedEnum::Option1 ];
		yield [ FakeStringBackedEnum::class, FakeStringBackedEnum::OptionA, FakeStringBackedEnum::OptionA ];
		yield [ FakeStringBackedEnum::class, 'A', FakeStringBackedEnum::OptionA ];
	}

	/** @param class-string<BackedEnum> $enumClass */
	#[Test, DataProvider('encodeSuccessCases')]
	public function encode_shouldProduceExpectedResult_whenValidValueGiven(string $enumClass, mixed $input, BackedEnum $expectedResult): void {
		$sut = new Enumeration($enumClass);

		$result = $sut->encode($input);

		$this->assertSame($expectedResult, $result);
	}

	public static function encodeFailCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ FakeIntBackedEnum::class, 0 ];
		yield [ FakeIntBackedEnum::class, 1.0 ];
		yield [ FakeStringBackedEnum::class, '' ];
		yield [ FakeStringBackedEnum::class, null ];
		yield [ FakeStringBackedEnum::class, [ ] ];
	}

	/** @param class-string<BackedEnum> $enumClass */
	#[Test, DataProvider('encodeFailCases')]
	public function encode_shouldProduceError_whenInvalidValueGiven(string $enumClass, mixed $input): void {
		$sut = new Enumeration($enumClass);

		$result = $sut->encode($input);

		$this->assertInstanceOf(Type\EncodeException::class, $result);
	}

	public static function restoreCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ FakeIntBackedEnum::class, 0, null ];
		yield [ FakeIntBackedEnum::class, 1.0, null ];
		yield [ FakeIntBackedEnum::class, FakeIntBackedEnum::Option1->value, FakeIntBackedEnum::Option1 ];
		yield [ FakeStringBackedEnum::class, '', null ];
		yield [ FakeStringBackedEnum::class, FakeStringBackedEnum::OptionA->value, FakeStringBackedEnum::OptionA ];
		yield [ FakeStringBackedEnum::class, null, null ];
	}

	/** @param class-string<BackedEnum> $enumClass */
	#[Test, DataProvider('restoreCases')]
	public function restore_shouldProduceExpectedResult(string $enumClass, mixed $input, ?BackedEnum $expectedResult): void {
		$sut = new Enumeration($enumClass);

		$result = $sut->restore($input);

		$this->assertSame($result, $expectedResult);
	}

}
