<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use Attribute;
use DateTime;
use DateTimeImmutable;
use DateTimeInterface;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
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
#[CoversClass(Types\DateTime::class)]
#[CoversMethod(Type\EncodeException::class, 'forUnexpectedType')]
final class DateTimeTest extends TypeTestCase {

	#[Test]
	public function DateTime_shouldBeUsableAsParameterAttribute(): void {
		$this->assertClassHasAttributeFlag(Types\DateTime::class, Attribute::TARGET_PARAMETER);
	}

	#[Test]
	public function __construct_shouldNotThrow(): void {
		// Act
		$result = new Types\DateTime;

		// Assert
		$this->assertSame(DateTimeImmutable::class, $result->storageClass);
	}

	public static function encodeSuccessCases(): iterable { // @phpstan-ignore missingType.iterableValue
		$dateTime = new DateTime;
		yield [ $dateTime, $dateTime ];
		$dateTimeImm = new DateTimeImmutable;
		yield [ $dateTimeImm, $dateTimeImm ];
		yield [ 1244505600, new DateTime('@1244505600') ];
		yield [ 1244505600.123, new DateTime('@1244505600.123') ];
	}

	#[Test, DataProvider('encodeSuccessCases')]
	public function encode_shouldProduceExpectedResult(mixed $input, DateTimeInterface $expectedResult): void {
		$sut = new Types\DateTime;

		$result = $sut->encode($input);

		$this->assertEquals($result, $expectedResult);
	}

	public static function encodeFailCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ '' ];
		yield [ '1244505600' ];
		yield [ '2009-06-09 12:01:02.123' ];
		yield [ true ];
		yield [ false ];
	}

	#[Test, DataProvider('encodeFailCases')]
	public function encode_shouldFail_whenInvalidTypeGiven(mixed $input): void {
		$sut = new Types\DateTime;

		$result = $sut->encode($input);

		$this->assertInstanceOf(Type\EncodeException::class, $result);
	}

	public static function restoreCases(): iterable { // @phpstan-ignore missingType.iterableValue
		$dateTime = new DateTime;
		yield [ $dateTime, DateTimeImmutable::createFromMutable($dateTime) ];
		$dateTimeImm = new DateTimeImmutable;
		yield [ $dateTimeImm, $dateTimeImm ];
		yield [ 1244505600, new DateTimeImmutable('@1244505600') ];
		yield [ 1244505600.123, new DateTimeImmutable('@1244505600.123') ];
		yield [ '1244505600', new DateTimeImmutable('@1244505600') ];
		yield [ '1244505600.123', new DateTimeImmutable('@1244505600.123') ];
		yield [ '2009-06-09 00:00:00.000', new DateTimeImmutable('@1244505600') ];
		yield [ '2009-06-09 00:00:00+00', new DateTimeImmutable('@1244505600') ];
		yield [ '2009-06-09 00:00:00+00:00', new DateTimeImmutable('@1244505600') ];
		yield [ '2009-06-09 00:00:00', null ];
		yield [ false, null ];
		yield [ [ ], null ];
	}

	#[Test, DataProvider('restoreCases')]
	public function restore_shouldProduceExpectedResult(mixed $input, ?DateTimeImmutable $expectedResult): void {
		$sut = new Types\DateTime;

		$result = $sut->restore($input);

		$this->assertEquals($result, $expectedResult);
	}

}
