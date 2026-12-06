<?php

namespace Slendium\OcdTests\Unit\Common;

use ArrayIterator;
use Exception;
use IteratorAggregate;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Runtime\PropertyHook;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Common\Blob;
use Slendium\Ocd\Common\ByteStream;
use Slendium\Ocd\Common\ByteStreams;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(ByteStreams::class)]
final class ByteStreamsTest extends TestCase {

	private const BYTE_STREAM_INTERFACES = [ ByteStream::class, IteratorAggregate::class ];

	#[Test]
	public function stream_shouldReturnEveryPart(): void {
		$stream = $this->createStubForIntersectionOfInterfaces(self::BYTE_STREAM_INTERFACES);
		$stream->method(PropertyHook::get('length'))
			->willReturn(10);
		$stream->method('getIterator')
			->willReturn(new ArrayIterator([ \str_repeat('a', 5), \str_repeat('b', 5) ]));

		$result = '';
		// @phpstan-ignore argument.type ($stream is ByteStream&IteratorAggregate)
		foreach (ByteStreams::stream($stream) as $part) {
			$result .= $part;
		}

		$this->assertSame('aaaaabbbbb', $result);
	}

	#[Test]
	public function stream_shouldCheckLengthOnlyOnce(): void {
		// Arrange
		$stream = $this->createMockForIntersectionOfInterfaces(self::BYTE_STREAM_INTERFACES);

		// Assert
		$stream->expects($this->once())
			->method(PropertyHook::get('length'));

		// Act @phpstan-ignore argument.type ($stream is ByteStream&IteratorAggregate)
		foreach (ByteStreams::stream($stream) as $_) { }
	}

	#[Test]
	public function stream_shouldNotCheckLength_whenExpectedLengthGiven(): void {
		// Arrange
		$stream = $this->createMockForIntersectionOfInterfaces(self::BYTE_STREAM_INTERFACES);

		// Assert
		$stream->expects($this->never())
			->method(PropertyHook::get('length'));

		// Act @phpstan-ignore argument.type ($stream is ByteStream&IteratorAggregate)
		foreach (ByteStreams::stream($stream, 0) as $_) { }
	}

	public static function streamLengthLies(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ 'aaaaa', 4 ];
		yield [ 'aaaaa', 6 ];
	}

	#[Test, DataProvider('streamLengthLies')]
	public function stream_shouldThrow_whenStreamReportsInvalidLength(string $bytes, int $reportedLength): void {
		// Arrange
		$stream = $this->createStubForIntersectionOfInterfaces(self::BYTE_STREAM_INTERFACES);
		$stream->method(PropertyHook::get('length'))
			->willReturn($reportedLength);
		$stream->method('getIterator')
			->willReturn(new ArrayIterator(\str_split($bytes, 1)));

		// Assert
		$this->expectException(Exception::class);

		// Act @phpstan-ignore argument.type ($stream is ByteStream&IteratorAggregate)
		foreach (ByteStreams::stream($stream) as $_) { }
	}

	#[Test]
	public function concat_shouldCombineAllPartsOfAllStreams(): void {
		$blob = new Blob('a');
		$stream = $this->createStubForIntersectionOfInterfaces(self::BYTE_STREAM_INTERFACES);
		$stream->method(PropertyHook::get('length'))
			->willReturn(2);
		$stream->method('getIterator')
			->willReturn(new ArrayIterator([ 'b', 'c' ]));

		// @phpstan-ignore argument.type ($stream is ByteStream&IteratorAggregate)
		$result = ByteStreams::concat($blob, $stream);

		$this->assertSame('abc', $result);
	}

}
