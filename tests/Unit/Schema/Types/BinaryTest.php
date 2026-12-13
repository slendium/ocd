<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use ArrayIterator;
use Attribute;
use IteratorAggregate;
use Exception;
use Stringable;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Runtime\PropertyHook;

use Slendium\Ocd\Common\Blob;
use Slendium\Ocd\Common\ByteStream;
use Slendium\Ocd\Common\ByteStreams;
use Slendium\Ocd\Schema\Type;
use Slendium\Ocd\Schema\Types\CheckedByteStream;
use Slendium\Ocd\Schema\Types\Binary;
use Slendium\OcdTests\Common\MockStringable;
use Slendium\OcdTests\Common\TestCase\TypeTestCase;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Binary::class)]
#[CoversClass(Type\EncodeException::class)]
#[CoversClass(CheckedByteStream::class)]
final class BinaryTest extends TypeTestCase {

	#[Test]
	public function Binary_shouldBeUsableAsParameter(): void {
		$this->assertClassHasAttributeFlag(Binary::class, Attribute::TARGET_PARAMETER);
	}

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$expectedByteLimit = 7_384_284;

		$result = new Binary(byteLimit: $expectedByteLimit);

		$this->assertSame(ByteStream::class, $result->storageClass);
		$this->assertSame($expectedByteLimit, $result->byteLimit);
	}

	public static function encodeSuccessCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ '5bc9c9b7-b45a-40de-8eb5-82a973466baa', '5bc9c9b7-b45a-40de-8eb5-82a973466baa' ];
		yield [ new Blob('dcb927fd-27fc-454b-8862-5f6460c94e5a'), 'dcb927fd-27fc-454b-8862-5f6460c94e5a' ];
		yield [ new MockStringable('45f42c49-42bb-4010-952e-8e3c4963f1f6'), '45f42c49-42bb-4010-952e-8e3c4963f1f6' ];
		yield [ null, '' ];
	}

	#[Test, DataProvider('encodeSuccessCases')]
	public function encode_shouldProduceExpectedResult(ByteStream|Stringable|string|null $input, string $expectedResult): void {
		$sut = new Binary;

		$result = ByteStreams::concat($sut->encode($input));

		$this->assertSame($expectedResult, $result);
	}

	public static function encodeErrorCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield 'int' => [ 0 ];
		yield 'float' => [ 0.0 ];
		yield 'array' => [ [ ] ];
		yield 'bool' => [ true ];
		yield 'stdClass' => [ (object)[ ] ];
	}

	#[Test, DataProvider('encodeErrorCases')]
	public function encode_shouldProduceError_whenWrongInput(mixed $input): void {
		$sut = new Binary;

		$result = $sut->encode($input);

		$this->assertInstanceOf(Type\EncodeException::class, $result);
	}

	#[Test]
	public function encode_shouldError_whenByteLimitIsNotRespected(): void {
		$sut = new Binary(byteLimit: 5);

		$resultOk = $sut->encode(\str_repeat('a', 5));
		$resultErr = $sut->encode(\str_repeat('a', 6));

		$this->assertInstanceOf(ByteStream::class, $resultOk);
		$this->assertInstanceOf(Type\EncodeException::class, $resultErr);
	}

	#[Test]
	public function encode_shouldOnlyCheckStreamLengthOnce(): void {
		// Arrange
		$sut = new Binary;
		$stream = $this->createMock(ByteStream::class);

		// Assert
		$stream->expects($this->once())
			->method(PropertyHook::get('length'));

		(void)ByteStreams::concat($sut->encode($stream));
	}

	#[Test]
	public function encode_shouldThrow_whenStreamLiesAboutLength(): void {
		// Arrange
		$sut = new Binary;
		$stream = $this->createStubForIntersectionOfInterfaces([ ByteStream::class, IteratorAggregate::class ]);
		$stream->method(PropertyHook::get('length'))
			->willReturn(5);
		$stream->method('getIterator')
			->willReturn(new ArrayIterator([ \str_repeat('a', 6) ]));

		// Assert
		$this->expectException(Exception::class);

		// Act @phpstan-ignore argument.type ($stream is ByteStream&IteratorAggregate)
		(void)ByteStreams::concat($sut->encode($stream));
	}

	#[Test]
	public function restore_shouldProduceExpectedResult(): void {
		$sut = new Binary;

		$expectedString = '6702b368-d8df-484e-a8b2-c6a17009093f';
		$this->assertSame($expectedString, ByteStreams::concat($sut->restore($expectedString)));

		$expectedStringable = 'fdc1165e-fe02-47ee-983a-b00061f1d459';
		$stringable = new MockStringable($expectedStringable);
		$this->assertSame($expectedStringable, ByteStreams::concat($sut->restore($stringable)));

		$stream = $this->createStubForIntersectionOfInterfaces([ ByteStream::class, IteratorAggregate::class ]);
		$this->assertSame($stream, $sut->restore($stream));
	}

	#[Test]
	public function restore_shouldNotCallToStringUntilResultUsed_whenStringableGiven(): void {
		// Arrange
		$called = false;
		$expectedString = '2d3a59a1-5ca0-453b-a0a5-0f1f606f5681';
		$stringable = new MockStringable(function () use (&$called, $expectedString) {
			$called = true;
			return $expectedString;
		});
		$sut = new Binary;

		// Act (restore only)
		$result = $sut->restore($stringable);

		// Assert (not called)
		$this->assertInstanceOf(ByteStream::class, $result);
		$this->assertFalse($called);

		// Act (stream the bytes of the restore result)
		$streamResult = ByteStreams::concat($result);
		/** @var bool $called */

		// Assert (called and expected result)
		$this->assertTrue($called);
		$this->assertSame($expectedString, $streamResult);
	}

}
