<?php

namespace Slendium\OcdTests\Unit\Collection;

use InvalidArgumentException;
use SortDirection;

use PHPUnit\Framework\Attributes\Test;

use Slendium\Ocd\Collection\SortableCommand;
use Slendium\Ocd\Collection\WriteCommand;
use Slendium\Ocd\Query\Ordering;
use Slendium\Ocd\Query\ValuePath;

/**
 * @internal
 * @phpstan-require-extends WriteCommandTestCase
 * @author C. Fahner
 * @copyright Slendium 2026
 */
trait CommonUpdateAndDeleteCommandUtilsTestCases {

	#[Test]
	public function enforceLimit_shouldThrow_whenCalledWithNonLimitableCommand(): void {
		// Arrange
		$command = new Mocks\MockWriteCommand;

		// Assert
		$this->expectException(InvalidArgumentException::class);

		// Act
		[ $this->getWriteCommandClass(), 'enforceLimit' ]($command, 10);
	}

	#[Test]
	public function enforceLimit_shouldNotThrow_whenCalledWithLimitableCommand(): void {
		$expectedResult = 1;
		$command = new Mocks\MockLimitableWriteCommand;

		[ $this->getWriteCommandClass(), 'enforceLimit' ]($command, $expectedResult);
		$result = $command->limit;

		$this->assertSame($expectedResult, $result);
	}

	#[Test]
	public function suggestLimit_shouldNotThrow_whenCalledWithNonLimitableCommand(): void {
		// Arrange
		$command = new Mocks\MockWriteCommand;

		// Assert
		$this->expectNotToPerformAssertions();

		// Act
		[ $this->getWriteCommandClass(), 'suggestLimit' ]($command, 1);
	}

	#[Test]
	public function suggestLimit_shouldApplyLimit_whenCalledWithLimitableCommand(): void {
		$expectedResult = 1;
		$command = new Mocks\MockLimitableWriteCommand;

		[ $this->getWriteCommandClass(), 'suggestLimit' ]($command, $expectedResult);
		$result = $command->limit;

		$this->assertSame($expectedResult, $result);
	}

	#[Test]
	public function enforceOrder_shouldApplySortOrder_whenCalledWithSortableCommand(): void {
		$order = [ new Ordering(new ValuePath([ 'field' ]), SortDirection::Ascending) ];
		$command = new Mocks\MockSortableWriteCommand;

		[ $this->getWriteCommandClass(), 'enforceOrder' ]($command, $order);

		$this->assertEquals($order, $command->order);
	}

	#[Test]
	public function enforceOrder_shouldThrow_whenCalledWithNonSortableCommand(): void {
		// Arrange
		$command = $this->createStub(WriteCommand::class);

		// Assert
		$this->expectException(InvalidArgumentException::class);

		// Act
		[ $this->getWriteCommandClass(), 'enforceOrder' ]($command, [ ]);
	}

}
