<?php

namespace Slendium\OcdTests\Unit;

use ArrayAccess;
use ArrayObject;
use Countable;
use Error;
use IteratorAggregate;
use SortDirection;
use Traversable;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Runtime\PropertyHook;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Cursor;
use Slendium\Ocd\Query\DocumentShape as Q;
use Slendium\Ocd\Query\Ordering;
use Slendium\Ocd\Query\ValuePath;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Cursor::class)]
final class CursorTest extends TestCase {

	#[Test]
	public function filter_shouldApplyPredicate(): void {
		// Arrange
		$filter = Q::createForId('22');
		$mock = $this->createMock(Cursor\Filterable::class);

		// Assert
		$mock->expects($this->once())
			->method(PropertyHook::set('filter'))
			->with($filter);

		// Act
		Cursor::filter($mock, $filter);
	}

	#[Test]
	public function skip_shouldApplySkip(): void {
		// Arrange
		$skip = 20;
		$mock = $this->createMock(Cursor\Scrollable::class);

		// Assert
		$mock->expects($this->once())
			->method(PropertyHook::set('skip'))
			->with($skip);

		// Act
		Cursor::skip($mock, $skip);
	}

	#[Test]
	public function limit_shouldApplyLimit(): void {
		// Arrange
		$limit = 50;
		$mock = $this->createMock(Cursor\Scrollable::class);

		// Assert
		$mock->expects($this->once())
			->method(PropertyHook::set('limit'))
			->with($limit);

		// Act
		Cursor::limit($mock, $limit);
	}

	#[Test]
	public function scroll_shouldApplyBothSkipAndLimit(): void {
		// Arrange
		$skip = 150;
		$limit = 50;
		$mock = $this->createMock(Cursor\Scrollable::class);

		// Assert
		$mock->expects($this->once())
			->method(PropertyHook::set('skip'))
			->with($skip);
		$mock->expects($this->once())
			->method(PropertyHook::set('limit'))
			->with($limit);

		// Act
		Cursor::scroll($mock, $skip, $limit);
	}

	#[Test]
	public function sort_shouldApplySort(): void {
		// Arrange
		$order = [
			new Ordering(new ValuePath([ 'field1' ]), SortDirection::Ascending),
			new Ordering(new ValuePath([ 'field2' ]), SortDirection::Descending)
		];
		$mock = $this->createMock(Cursor\Sortable::class);

		// Assert
		$mock->expects($this->once())
			->method(PropertyHook::set('order'))
			->with($order);

		// Act
		Cursor::sort($mock, $order);
	}

	public static function firstFetchableCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ new ArrayObject([ 'id' => 1 ]) ];
		yield [ null ];
	}

	#[Test, DataProvider('firstFetchableCases')]
	public function first_shouldReturnValueFromFetchFirst_whenInstanceOfFirstFetchable(mixed $fetchedFirst): void {
		$interfaces = [ Traversable::class, Cursor\Scrollable::class, Cursor\FirstFetchable::class ];
		$stub = $this->createStubForIntersectionOfInterfaces($interfaces);
		$stub->method('fetchFirst')
			->willReturn($fetchedFirst);

		$result = Cursor::first($stub); // @phpstan-ignore argument.type (stubobject)

		$this->assertSame($fetchedFirst, $result);
	}

	#[Test]
	public function first_shouldSetLimitTo1DuringInvocationAndRestoreOriginalAfter_whenNotFirstFetchable(): void {
		$originalLimit = 99;
		$limitDuringIteration = null;
		$cursor = new CursorTest\FakeScrollableCursor(0, $originalLimit, function() use (&$limitDuringIteration) {
			$limitDuringIteration = $this->limit;
		});

		/** @var Cursor\Scrollable&Traversable<ArrayAccess<non-empty-string,mixed>&Countable&Traversable<non-empty-string,mixed>> $cursor */
		Cursor::first($cursor);

		$this->assertSame($originalLimit, $cursor->limit);
		$this->assertSame(1, $limitDuringIteration);
	}

	#[Test]
	public function first_shouldReturnDocument_whenTraversableNotEmpty(): void {
		$interfaces = [ IteratorAggregate::class, Cursor\Scrollable::class ];
		$stub = $this->createStubForIntersectionOfInterfaces($interfaces);
		$stub->method('getIterator')
			->willReturn((function() { yield new ArrayObject([ 'id' => 1 ]); })());

		$result = Cursor::first($stub); // @phpstan-ignore argument.type (stubobject)

		$this->assertNotNull($result);
	}

	#[Test]
	public function first_shouldReturnDocument_whenTraversableEmpty(): void {
		$interfaces = [ IteratorAggregate::class, Cursor\Scrollable::class ];
		$stub = $this->createStubForIntersectionOfInterfaces($interfaces);
		$stub->method('getIterator')
			->willReturn((function() { yield from [ ]; })());

		$result = Cursor::first($stub); // @phpstan-ignore argument.type (stubobject)

		$this->assertNull($result);
	}

}
