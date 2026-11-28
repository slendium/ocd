<?php

namespace Slendium\OcdTests\Unit\Query;

use SortDirection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Query\Ordering;
use Slendium\Ocd\Query\SortOrder;
use Slendium\Ocd\Query\ValuePath;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(SortOrder::class)]
final class SortOrderTest extends TestCase {

	#[Test]
	public function fromMap_shouldProduceExpectedList(): void {
		$map = [ 'field1' => SortDirection::Ascending, 'field2' => SortDirection::Descending ];

		$result = SortOrder::fromMap($map);

		$this->assertSame(\count($map), \count($result));
		$this->assertSame([ 'field1' ], $result[0]->path->fieldPath);
		$this->assertSame($map['field1'], $result[0]->direction);
		$this->assertSame([ 'field2' ], $result[1]->path->fieldPath);
		$this->assertSame($map['field2'], $result[1]->direction);
	}

	#[Test]
	public function forFieldAsc_shouldProduceExpectedList(): void {
		$field = 'a6b7c5b1-cbcd-41ad-84ba-6547fe971fc5';

		$result = SortOrder::forFieldAsc($field);

		$this->assertSame(1, \count($result));
		$this->assertSame([ $field ], $result[0]->path->fieldPath);
		$this->assertSame(SortDirection::Ascending, $result[0]->direction);
	}

	#[Test]
	public function forFieldDesc_shouldProduceExpectedList(): void {
		$field = '6e4fe040-1c9b-4713-9d37-c1f81da673d0';

		$result = SortOrder::forFieldDesc($field);

		$this->assertSame(1, \count($result));
		$this->assertSame([ $field ], $result[0]->path->fieldPath);
		$this->assertSame(SortDirection::Descending, $result[0]->direction);
	}

	public static function sortDirectionCases(): iterable { // @phpstan-ignore missingType.iterableValue
		foreach (SortDirection::cases() as $case) {
			yield [ $case ];
		}
	}

	#[Test, DataProvider('sortDirectionCases')]
	public function forField_shouldProduceExpectedList(SortDirection $direction): void {
		$field = '9dc42139-89d0-46b9-817c-f8aa25e4208f';

		$result = SortOrder::forField($field, $direction);

		$this->assertSame(1, \count($result));
		$this->assertSame([ $field ], $result[0]->path->fieldPath);
		$this->assertSame($direction, $result[0]->direction);
	}

}
