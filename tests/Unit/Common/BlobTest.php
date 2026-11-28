<?php

namespace Slendium\OcdTests\Unit\Common;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Common\Blob;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Blob::class)]
final class BlobTest extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$bytes = '5fb02bac-3908-4f58-9108-c2794dfb95a2';

		$result = new Blob(bytes: $bytes);

		$this->assertSame($bytes, $result->bytes);
	}

}
