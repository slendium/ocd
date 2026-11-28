<?php

namespace Slendium\OcdTests\Unit\Schema;

use DateTimeInterface;
use ReflectionMethod;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Common\Blob;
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

	public static function getSerializeTypeValidCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ TypeInfoTest\BlobType::class, Blob::class ];
		yield [ TypeInfoTest\DateTimeInterfaceType::class, DateTimeInterface::class ];
		yield [ TypeInfoTest\ArrayType::class, 'array' ];
		yield [ TypeInfoTest\StringType::class, 'string' ];
		yield [ TypeInfoTest\ErrorableStringType::class, 'string' ];
		yield [ TypeInfoTest\FloatType::class, 'float' ];
		yield [ TypeInfoTest\IntType::class, 'int' ];
		yield [ TypeInfoTest\BoolType::class, 'bool' ];
	}

	/** @param class-string<Type> $typeClass */
	#[Test, DataProvider('getSerializeTypeValidCases')]
	public function getSerializeType_shouldReturnExpectedResult(string $typeClass, string $expectedResult): void {
		// Act
		$result = TypeInfo::getSerializeType($typeClass);

		// Assert
		$this->assertSame($expectedResult, $result);
	}

	public static function getSerializeTypeInvalidCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield 'A|B' => [ TypeInfoTest\DualUnionType::class ];
		yield 'iterable' => [ TypeInfoTest\IterableType::class ];
		yield 'error|A|B' => [ TypeInfoTest\TooManyTypes::class ];
		yield 'A&B' => [ TypeInfoTest\IntersectionType::class ];
		yield '(A&B)|C' => [ TypeInfoTest\IntersectionUnionType::class ];
	}

	/** @param class-string<Type> $typeClass */
	#[Test, DataProvider('getSerializeTypeInvalidCases')]
	public function getSerializeType_shouldThrow_whenGivenInvalidClass(string $typeClass): void {
		// Assert
		$this->expectException(TypeException::class);

		// Act
		$_ = TypeInfo::getSerializeType($typeClass);
	}

	#[Test]
	public function getSerializeType_shouldBeAbleToAssumeThatTypeSerializeDoesNotAllowNullReturns(): void {
		$reflector = new ReflectionMethod(Type::class, 'serialize');

		$result = $reflector->getReturnType()?->allowsNull();

		$this->assertFalse($result);
	}

}
