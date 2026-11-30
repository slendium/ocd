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
#[CoversClass(Update\Append::class)]
final class AppendTest extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$path = new ValuePath([ 'test', 'inner' ]);
		$value = 10;

		$result = new Update\Append(path: $path, value: $value);

		$this->assertSame($path, $result->path);
		$this->assertSame($value, $result->value);
	}

	public function test_accept_shouldCallAppropriateMethod(): void {
		// Arrange
		$sut = new Update\Append(new ValuePath([ 'foo' ]), 2);
		$mock = $this->createMock(UpdateVisitor::class);

		// Assert
		$mock->expects($this->once())
			->method('visitAppend')
			->with($sut);

		// Act
		$sut->accept($mock);
	}

}
