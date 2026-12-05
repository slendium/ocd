<?php

namespace Slendium\Ocd\Schema;

use Closure;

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

	/** @codeCoverageIgnore */
	private function __construct() { }

}
