<?php

namespace Slendium\Ocd\Common;

use NoDiscard;
use RuntimeException;

/**
 * Utilities for working with byte streams.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class ByteStreams {

	/**
	 * Safely streams each part with respect to the stated length of the stream.
	 *
	 * Checks the stream length once at the start and throws an exception when the actual iteration
	 * exceeds that length.
	 *
	 * @since 1.0
	 * @param ?int<0,max> $expectedLength
	 * @return iterable<int, non-empty-string>
	 */
	#[NoDiscard]
	public static function stream(ByteStream $stream, ?int $expectedLength = null): iterable {
		$expectedLength ??= $stream->length;

		$byteCount = 0;
		foreach ($stream as $part) {
			$partLength = \strlen($part);
			if ($byteCount + $partLength > $expectedLength) {
				$received = $byteCount + $partLength;
				throw new RuntimeException("Expected $expectedLength bytes but already received $received bytes");
			}

			yield $part;
			$byteCount += $partLength;
		}

		if ($byteCount !== $expectedLength) {
			throw new RuntimeException("Received $byteCount bytes but expected $expectedLength");
		}
	}

	/**
	 * Concatenates a number of byte streams into a single byte string.
	 * @since 1.0
	 */
	#[NoDiscard]
	public static function concat(ByteStream ...$streams): string {
		$concatenated = '';
		foreach ($streams as $stream) {
			foreach (self::stream($stream) as $part) {
				$concatenated .= $part;
			}
		}
		return $concatenated;
	}

	/** @codeCoverageIgnore */
	private function __construct() { }

}
