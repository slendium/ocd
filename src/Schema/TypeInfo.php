<?php

namespace Slendium\Ocd\Schema;

use Closure;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionUnionType;

use Slendium\Ocd\Query\Update;
use Slendium\Ocd\Query\ValuePath;

/**
 * Meta information provider about "schema {@see Type}'s."
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class TypeInfo {

	/**
	 * @since 1.0
	 * @param Type $type
	 * @return Closure(non-empty-string $field, mixed $value):(Type\EncodeException|iterable<Update>)
	 */
	public static function getUpdateGenerator(Type $type): Closure {
		if ($type instanceof Type\CustomUpdate) {
			return $type->generateUpdates(...);
		}

		return static function(string $field, mixed $value) use ($type) {
			/** @var non-empty-string $field */
			$encoded = $type->encode($value);
			return $encoded instanceof Type\EncodeException
				? $encoded
				: [ new Update\Set(new ValuePath([ $field ]), $encoded) ];
		};
	}

	/**
	 * Returns the type that the given "schema type" encodes to.
	 * @since 1.0
	 * @param class-string<Type> $typeClass
	 * @return class-string|'array'|'string'|'float'|'int'|'bool'
	 */
	public static function getEncodedType(string $typeClass): string {
		$reflectedType = new ReflectionMethod($typeClass, 'encode')->getReturnType();
		/** @var \ReflectionType $reflectedType */

		if ($reflectedType instanceof ReflectionNamedType) {
			return self::getEncodedTypeFromNamedType($reflectedType, $typeClass);
		} else if ($reflectedType instanceof ReflectionUnionType) {
			return self::getEncodedTypeFromUnionType($reflectedType, $typeClass);
		}

		throw TypeException::forAmbiguousEncoding($typeClass, $reflectedType);
	}

	/** @return class-string|'array'|'string'|'float'|'int'|'bool' */
	private static function getEncodedTypeFromUnionType(ReflectionUnionType $union, string $typeClass): string {
		$types = $union->getTypes();
		if (\count($types) > 2) {
			throw TypeException::forAmbiguousEncoding($typeClass, $union);
		}

		$encodedTypes = [ ];
		foreach ($types as $type) {
			if (!($type instanceof ReflectionNamedType)) {
				throw TypeException::forAmbiguousEncoding($typeClass, $union);
			}

			$name = $type->getName();
			if ($name !== Type\EncodeException::class) {
				$encodedTypes[] = self::getEncodedTypeFromNamedType($type, $typeClass);
			}
		}

		return \count($encodedTypes) !== 1
			? throw TypeException::forAmbiguousEncoding($typeClass, $union)
			: $encodedTypes[0];
	}

	/** @return class-string|'array'|'string'|'float'|'int'|'bool' */
	private static function getEncodedTypeFromNamedType(ReflectionNamedType $type, string $typeClass): string {
		// no need to check $type->allowsNull() since the interface does not allow null returns

		return !$type->isBuiltin() || self::isEncodableBuiltin($type->getName()) // @phpstan-ignore return.type
			? $type->getName()
			: throw TypeException::forUnsupportedEncoding($typeClass, $type->getName());
	}

	/** @phpstan-assert-if-true 'array'|'string'|'float'|'int'|'bool' $name */
	private static function isEncodableBuiltin(string $name): bool {
		return match($name) {
			'array', 'string', 'float', 'int', 'bool' => true,
			default => false
		};
	}

	/** @codeCoverageIgnore */
	private function __construct() { }

}
