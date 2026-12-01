<?php

namespace Slendium\OcdTests\Unit\Schema;

use SortDirection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Schema\IndexPart;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(IndexPart::class)]
final class IndexPartTest extends TestCase {

	public static function constructCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ 'bb608ee7-9286-4d86-86e6-bbb2c8c44985', SortDirection::Ascending ];
		yield [ 'c43aeeb2-e825-43f1-9d0d-aa6a2f684e49', SortDirection::Descending ];
		yield [ 'd150b928-ed3d-42e0-8cd2-6bd124712295', null ];
	}

	#[Test, DataProvider('constructCases')]
	public function __construct_shouldNotThrow(string $field, ?SortDirection $direction): void {
		$result = new IndexPart(field: $field, direction: $direction);

		$this->assertSame($field, $result->field);
		$this->assertSame($direction, $result->direction);
	}

}
