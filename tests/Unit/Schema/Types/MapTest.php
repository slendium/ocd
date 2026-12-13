<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use stdClass;
use ArrayAccess;
use Attribute;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

use Slendium\Ocd\Query\Update;
use Slendium\Ocd\Query\ValuePath;
use Slendium\Ocd\Schema\Type;
use Slendium\Ocd\Schema\Types\Map;
use Slendium\OcdTests\Common\StubDictionary;
use Slendium\OcdTests\Common\TestCase\TypeTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Map::class)]
#[CoversMethod(Type\EncodeException::class, 'forUnexpectedType')]
final class MapTest extends TypeTestCase {

	#[Test]
	public function Map_shouldBeUsableAsParameterAttribute(): void {
		$this->assertClassHasAttributeFlag(Map::class, Attribute::TARGET_PARAMETER);
	}

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$result = new Map;

		$this->assertSame(Type\StorageClass::Dictionary, $result->storageClass);
	}

	#[Test]
	public function getDefault_shouldReturnExpectedResult(): void {
		$sut = new Map;

		$result = $sut->getDefault();

		$this->assertEquals(new stdClass, $result);
	}

	public static function isDefaultCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ [ ], true ];
		yield [ new stdClass, true ];
		yield [ '', false ];
		yield [ false, false ];
		yield [ [ 'a' => 2 ], false ];
		$obj = new stdClass;
		$obj->foo = 'hi';
		yield [ $obj, false ];
		$objWithPrivate = new class extends stdClass {
			private mixed $foo = 10; // @phpstan-ignore property.onlyWritten (test object)
		};
		yield [ $objWithPrivate, true ];
		$objWithPublic = new class extends stdClass {
			public mixed $foo = 10;
		};
		yield [ $objWithPublic, false ];
	}

	#[Test, DataProvider('isDefaultCases')]
	public function isDefault_shouldReturnExpectedResult(mixed $input, bool $expectedResult): void {
		$sut = new Map;

		$result = $sut->isDefault($input);

		$this->assertSame($expectedResult, $result);
	}

	/** @return iterable<mixed> */
	public static function validEmptyValues(): iterable {
		yield from [ 0, 0.0, '', false, [ ], new stdClass ];
	}

	public static function encodeSuccessCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ null, new stdClass ];
		yield [ [ ], new stdClass ];
		yield [ [ 'foo' => 10 ], [ 'foo' => 10 ] ];
		yield [ (object)[ 'foo' => 10 ], [ 'foo' => 10 ] ];
		yield [ [ 1, 2, 3 ], (object)[ 1, 2, 3 ] ];
		yield [ new StubDictionary([ 1, 2, 3 ]), (object)[ 1, 2, 3 ] ];
		yield [ new StubDictionary([ 'foo' => 1 ]), [ 'foo' => 1 ] ];

		// nulls should be ignored
		yield [ [ 'foo' => 1, 'null' => null ], [ 'foo' => 1 ] ];
		yield [ (object)[ 'foo' => 1, 'null' => null ], [ 'foo' => 1 ] ];
		yield [ new StubDictionary([ 'foo' => 1, 'null' => null ]), [ 'foo' => 1 ] ];

		// explicitly ensure that other "empty" values are allowed
		foreach (self::validEmptyValues() as $case) {
			yield [ [ 'foo' => $case ], [ 'foo' => $case ] ];
			yield [ (object)[ 'foo' => $case ], [ 'foo' => $case ] ];
			yield [ new StubDictionary([ 'foo' => $case ]), [ 'foo' => $case ] ];
		}

		// edge case: the `null` gets filtered out resulting in an assoc. array that does not need (object)-casting
		yield [ [ null, 1, 2 ], [ 1 => 1, 2 => 2 ] ];
		yield [ (object)[ null, 1, 2 ], [ 1 => 1, 2 => 2 ] ];
		yield [ new StubDictionary([ null, 1, 2 ]), [ 1 => 1, 2 => 2 ] ];
		// however when the `null` is at the end, the array remains a list and thus needs casting
		yield [ [ 2, 1, null ], (object)[ 2, 1 ] ];
		yield [ (object)[ 2, 1, null ], (object)[ 2, 1 ] ];
		yield [ new StubDictionary([ 2, 1, null ]), (object)[ 2, 1 ] ];
	}

	/** @param stdClass|array<mixed> $expectedResult */
	#[Test, DataProvider('encodeSuccessCases')]
	public function encode_shouldReturnExpectedResult_whenValidTypeGiven(mixed $input, stdClass|array $expectedResult): void {
		$sut = new Map;

		$result = $sut->encode($input);

		$this->assertEquals($expectedResult, $result);
	}

	#[Test]
	public function encode_shouldReturnError_whenNonDictionaryGiven(): void {
		$sut = new Map;

		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode(10));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode('{}'));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode('[]'));
		// a dictionary should require all of ArrayAccess, Countable and Traversable
		$arrayAccessStub = $this->createStub(ArrayAccess::class);
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode($arrayAccessStub));
	}

	public static function restoreCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ '', [ ] ];
		yield [ '{}', [ ] ];
		yield [ '[]', [ ] ];
		yield [ '{"foo":1}', [ 'foo' => 1 ] ];
		$passthroughCases = [
			[ ],
			[ 'foo' => 1 ],
			[ 1, 2, 3 ]
		];
		foreach ($passthroughCases as $case) {
			yield [ $case, $case ];
			yield [ (object)$case, $case ];
			yield [ new StubDictionary($case), $case ];
		}
		foreach ([ 0, 0.0, 'foo', true, false, null ] as $nullCase) {
			yield [ $nullCase, null ];
		}
	}

	/** @param ?array<mixed> $expectedResult */
	#[Test, DataProvider('restoreCases')]
	public function restore_shouldProduceExpectedResult(mixed $input, ?array $expectedResult): void {
		$sut = new Map;

		$result = $sut->restore($input);

		$this->assertSame($expectedResult, $result);
	}

	public static function generateUpdatesCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ [ ], 'foo', [ ] ];
		yield [ new stdClass, 'foo', [ ] ];
		yield [ new StubDictionary, 'foo', [ ] ];

		$setAndResetInput = [ 'foo' => 1, 'null' => null ];
		$setAndResetOutput = [
			new Update\Set(new ValuePath([ 'foo' ], [ 'foo' ]), 1),
			new Update\Reset(new ValuePath([ 'foo' ], [ 'null' ]))
		];
		yield [ $setAndResetInput, 'foo', $setAndResetOutput ];
		yield [ (object)$setAndResetInput, 'foo', $setAndResetOutput ];
		yield [ new StubDictionary($setAndResetInput), 'foo', $setAndResetOutput ];
	}

	/**
	 * @param non-empty-string $field
	 * @param array<Update> $expectedResult
	 */
	#[Test, DataProvider('generateUpdatesCases')]
	public function generateUpdates_shouldProduceUpdateList_whenValidInputGiven(mixed $input, string $field, array $expectedResult): void {
		$sut = new Map;

		$result = $sut->generateUpdates($field, $input);

		$this->assertIsIterable($result);
		$this->assertEqualsCanonicalizing($expectedResult, \iterator_to_array($result));
	}

	public static function generateUpdateErrorCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ 0 ];
		yield [ 0.0 ];
		yield [ true ];
		yield [ false ];
		yield [ '' ];
		yield [ '{}' ];
		yield [ null ];
	}

	#[Test, DataProvider('generateUpdateErrorCases')]
	public function generateUpdates_shouldError_whenInvalidInputGiven(mixed $input): void {
		$sut = new Map;

		$result = $sut->generateUpdates('foo', $input);

		$this->assertInstanceOf(Type\EncodeException::class, $result);
	}

}
