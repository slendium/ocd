<?php

namespace Slendium\OcdTests\Unit\Common;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Common\Blob;
use Slendium\OcdTests\Common\MockStringable;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Blob::class)]
final class BlobTest extends TestCase {

	#[Test]
	public function fromStringable_shouldNotCallToStringUntilBytesAccessed(): void {
		// Arrange
		$called = false;
		$expectedResultString = '5ba0fff4-4ad1-4785-be8f-ecc79d28aa7e';
		$stringable = new MockStringable(function () use (&$called, $expectedResultString) {
			$called = true;
			return $expectedResultString;
		});

		// Act (create the ghost)
		$result = Blob::fromStringable($stringable);

		// Assert (stringable untouched)
		$this->assertFalse($called);

		// Act (trigger __toString())
		$resultString = $result->bytes;
		/** @var bool $called */

		// Assert
		$this->assertTrue($called);
		$this->assertSame($expectedResultString, $resultString);
	}

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$bytes = '5fb02bac-3908-4f58-9108-c2794dfb95a2';

		$result = new Blob(bytes: $bytes);

		$this->assertSame($bytes, $result->bytes);
	}

	#[Test]
	public function length_shouldReportStringLength(): void {
		$bytes = '7ba3cb3d-ec07-4922-8c3f-69cfedf51201';

		$result = new Blob($bytes);

		$this->assertSame(\strlen($bytes), $result->length);
	}

	#[Test]
	public function getIterator_shouldYieldEntireString(): void {
		$bytes = '16ada8ac-b528-44a2-b77f-d5d40bb0a66b';
		$sut = new Blob($bytes);

		$result = '';
		foreach ($sut as $part) {
			$result .= $part;
		}

		$this->assertSame($bytes, $result);
	}

}
