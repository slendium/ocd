<?php

namespace Slendium\Ocd\Schema\Types;

use stdClass;
use ArrayAccess;
use Countable;
use Attribute;
use Override;
use Traversable;

use Slendium\Ocd\Query\Update;
use Slendium\Ocd\Query\ValuePath;
use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class Map implements Type, Type\Defaultable, Type\CustomUpdate {

	private const array EXPECTED_TYPES = [ '(ArrayAccess&Countable&Traversable)', 'stdClass', 'array' ];

	#[Override]
	public final readonly Type\StorageClass $storageClass = Type\StorageClass::Dictionary;

	/** @return Type\EncodeException|stdClass|array<mixed> */
	#[Override]
	public function encode(mixed $value): Type\EncodeException|stdClass|array {
		if ($value === null) {
			return new stdClass;
		} else if (!self::isDictionary($value)) {
			return Type\EncodeException::forUnexpectedType($value, self::EXPECTED_TYPES);
		}

		$output = [ ];
		// @phpstan-ignore foreach.nonIterable (deliberately iterating stdClass here)
		foreach ($value as $key => $mapValue) {
			if ($mapValue !== null) {
				$output[$key] = $mapValue;
			}
		}

		return \array_is_list($output)
			? (object)$output
			: $output;
	}

	/** @return ($stored is Traversable|stdClass|array<mixed>|'' ? array<mixed> : ?array<mixed>) */
	#[Override]
	public function restore(mixed $stored): ?array {
		return match(true) {
			$stored === '' => [ ],
			\is_string($stored) => self::decodeJsonDictionary($stored),
			\is_array($stored) => $stored,
			$stored instanceof Traversable => \iterator_to_array($stored, preserve_keys: true),
			$stored instanceof stdClass => (array)$stored,
			default => null
		};
	}

	/** @return ($value is (ArrayAccess<string|int,mixed>&Countable&Traversable<string|int,mixed>)|stdClass|array<mixed> ? iterable<Update> : Type\EncodeException) */
	#[Override]
	public function generateUpdates(string $field, mixed $value): Type\EncodeException|iterable {
		return self::isDictionary($value)
			? $this->generateDictionaryUpdates($field, $value)
			: Type\EncodeException::forUnexpectedType($value, self::EXPECTED_TYPES);
	}

	#[Override]
	public function isDefault(mixed $value): bool {
		return \is_array($value) && empty($value)
			|| $value instanceof stdClass && empty(\get_object_vars($value));
	}

	#[Override]
	public function getDefault(): stdClass {
		return new stdClass;
	}

	/**
	 * @param non-empty-string $field
	 * @param (ArrayAccess<string|int,mixed>&Countable&Traversable<string|int,mixed>)|stdClass|array<mixed> $changes
	 * @return iterable<Update>
	 */
	private function generateDictionaryUpdates(string $field, (ArrayAccess&Countable&Traversable)|stdClass|array $changes): iterable {
		// @phpstan-ignore foreach.nonIterable (deliberately iterating stdClass)
		foreach ($changes as $key => $value) {
			$path = new ValuePath([ $field ], [ $key ]);
			yield $value !== null
				? new Update\Set($path, $value)
				: new Update\Reset($path);
		}
	}

	/** @return ?array<mixed> */
	private static function decodeJsonDictionary(string $json): ?array {
		$dictionary = \json_decode($json, associative: true);
		return \is_array($dictionary)
			? $dictionary
			: null;
	}

	/** @phpstan-assert-if-true (ArrayAccess<string|int,mixed>&Countable&Traversable<string|int,mixed>)|stdClass|array<mixed> $value */
	private static function isDictionary(mixed $value): bool {
		return \is_array($value)
			|| $value instanceof stdClass
			|| $value instanceof ArrayAccess && $value instanceof Countable && $value instanceof Traversable;
	}

}
