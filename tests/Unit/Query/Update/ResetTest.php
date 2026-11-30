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
#[CoversClass(Update\Reset::class)]
final class ResetTest extends TestCase {

	#[Test]
	public function __construct_shouldNotThrow(): void {
		$path = new ValuePath([ 'test' ]);

		$result = new Update\Reset(path: $path);

		$this->assertSame($path, $result->path);
	}

	#[Test]
	public function accept_shouldCallAppropriateMethod(): void {
		// Arrange
		$sut = new Update\Reset(new ValuePath([ 'foo' ]));
		$mock = $this->createMock(UpdateVisitor::class);

		// Assert
		$mock->expects($this->once())
			->method('visitReset')
			->with($sut);

		// Act
		$sut->accept($mock);
	}

}
