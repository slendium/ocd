<?php

namespace Slendium\OcdTests\Unit\Schema\Types;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Schema\Type;
use Slendium\Ocd\Schema\Types\Bool_;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class Bool_Test extends TestCase {

	#[Test]
	public function __construct_shouldProduceExpectedType(): void {
		// Act
		$result = new Bool_;

		// Assert
		$this->assertSame(Type\StorageClass::Bool, $result->storageClass);
		$this->assertSame(false, $result->getDefault());
		$this->assertTrue($result->isDefault(false));
		$this->assertFalse($result->isDefault(true));
		$this->assertFalse($result->isDefault(''));
		$this->assertFalse($result->isDefault('0'));
		$this->assertFalse($result->isDefault(0));
		$this->assertFalse($result->isDefault(0.0));
	}

	#[Test]
	public function encode_shouldProduceExpectedResult(): void {
		// Arrange
		$sut = new Bool_;

		// Act + Assert
		$this->assertSame(true, $sut->encode(true));
		$this->assertSame(false, $sut->encode(false));
		$this->assertSame(false, $sut->encode(null));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode(0));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode(0.0));
		$this->assertInstanceOf(Type\EncodeException::class, $sut->encode('0'));
	}

	#[Test]
	public function restore_shouldProduceExpectedResult(): void {
		// Arrange
		$sut = new Bool_;

		// Act + Assert
		$this->assertTrue($sut->restore(true));
		$this->assertFalse($sut->restore(false));
		$this->assertTrue($sut->restore(1));
		$this->assertFalse($sut->restore(0));
		$this->assertFalse($sut->restore(''));
		$this->assertFalse($sut->restore('0'));
		$this->assertTrue($sut->restore('true'));
		$this->assertTrue($sut->restore('false'));
		$this->assertNull($sut->restore([ ]));
		$this->assertNull($sut->restore(0.0));
		$this->assertNull($sut->restore(null));
	}

}
