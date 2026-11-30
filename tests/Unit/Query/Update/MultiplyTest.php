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
#[CoversClass(Update\Multiply::class)]
final class MultiplyTest extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$path = new ValuePath([ 'test' ]);
		$amount = 2.5;

		$result = new Update\Multiply(path: $path, amount: $amount);

		$this->assertSame($path, $result->path);
		$this->assertSame($amount, $result->amount);
	}

	#[Test]
	public function accept_shouldCallAppropriateMethod(): void {
		// Arrange
		$sut = new Update\Multiply(new ValuePath([ 'foo' ]), 2);
		$mock = $this->createMock(UpdateVisitor::class);

		// Assert
		$mock->expects($this->once())
			->method('visitMultiply')
			->with($sut);

		// Act
		$sut->accept($mock);
	}

}
