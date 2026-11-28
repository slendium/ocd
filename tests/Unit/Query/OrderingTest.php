<?php

namespace Slendium\OcdTests\Unit\Query;

use SortDirection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Query\Ordering;
use Slendium\Ocd\Query\ValuePath;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Ordering::class)]
final class OrderingTest extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$fieldPath = [ 'foo' ];
		$path = new ValuePath($fieldPath);
		$direction = SortDirection::Ascending;

		$result = new Ordering(path: $path, direction: $direction);

		$this->assertSame($fieldPath, $result->path->fieldPath);
		$this->assertSame($direction, $result->direction);
	}

}
