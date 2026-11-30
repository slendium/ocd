<?php

namespace Slendium\OcdTests\Unit\Update\Stmt;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Query\Update;
use Slendium\Ocd\Query\UpdateVisitor;
use Slendium\Ocd\Query\ValuePath;

/**
 * BC tests. Properties, labeled parameters and constructor defaults should not change.
 *
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Update\Add::class)]
final class AddTest extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$path = new ValuePath([ 'test' ]);
		$amount = 1;

		$result = new Update\Add(path: $path, amount: $amount);

		$this->assertSame($path, $result->path);
		$this->assertSame($amount, $result->amount);
	}

	#[Test]
	public function accept_shouldCallAppropriateMethod(): void {
		// Arrange
		$sut = new Update\Add(new ValuePath([ 'foo' ]), 5);
		$mock = $this->createMock(UpdateVisitor::class);

		// Assert
		$mock->expects($this->once())
			->method('visitAdd')
			->with($sut);

		// Act
		$sut->accept($mock);
	}

}
