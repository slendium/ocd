<?php

namespace Slendium\OcdTests\Unit\Schema;

use DateTimeInterface;
use ReflectionMethod;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Common\Blob;
use Slendium\Ocd\Query\Update;
use Slendium\Ocd\Query\ValuePath;
use Slendium\Ocd\Schema\StorageClass;
use Slendium\Ocd\Schema\Type;
use Slendium\Ocd\Schema\TypeException;
use Slendium\Ocd\Schema\TypeInfo;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class TypeInfoTest extends TestCase {

	#[Test]
	public function getUpdateGenerator_shouldProduceCustomUpdates_whenInterfaceImplemented(): void {
		// Arrange
		$field = 'foo';
		$value = 'afdbbf1c-85b2-4e65-8927-8c9a4f81de19';
		$type = $this->createMockForIntersectionOfInterfaces([ Type::class, Type\CustomUpdate::class ]);

		// Assert
		$type->expects($this->once())
			->method('generateUpdates')
			->with($field, $value);

		// Act
		TypeInfo::getUpdateGenerator($type)($field, $value); // @phpstan-ignore argument.type (mock is a Type)
	}

	#[Test]
	public function getUpdateGenerator_shouldProduceSetUpdate_whenTypeDoesNotImplementCustomUpdate(): void {
		$field = '3311cf32-5965-4bb3-b291-b84817d6dd51';
		$value = '1254af4e-eefa-4e31-9731-bff2443b9176';
		$type = $this->createStub(Type::class);
		$type->method('encode')
			->willReturn($value);

		$result = TypeInfo::getUpdateGenerator($type)($field, null);

		$this->assertIsIterable($result);
		$result = \iterator_to_array($result);
		$this->assertEquals([ new Update\Set(new ValuePath([ $field ]), $value) ], $result);
	}

	#[Test]
	public function getUpdateGenerator_shouldProduceError_whenNotEncodable(): void {
		$exception = new Type\EncodeException;
		$type = $this->createStub(Type::class);
		$type->method('encode')
			->willReturn($exception);

		$result = TypeInfo::getUpdateGenerator($type)('foo', null);

		$this->assertSame($exception, $result);
	}

}
