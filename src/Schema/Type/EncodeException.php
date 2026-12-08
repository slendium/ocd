<?php

namespace Slendium\Ocd\Schema\Type;

use Exception;

/**
 * An error that is returned for values that could not be encoded into a database representation.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class EncodeException extends Exception {

	/**
	 * @since 1.0
	 * @param list<non-empty-string>|non-empty-string $allowed
	 */
	public static function forUnexpectedType(mixed $value, array|string $allowed): self {
		$shortName = \get_debug_type($value)
			|> \explode('\\', ?)
			|> \array_last(?);

		if (\is_array($allowed)) {
			$allowed = \implode('|', $allowed);
		}

		return new self("Expected $allowed, not $shortName");
	}

	/** @since 1.0 */
	public static function forNonFiniteFloat(float $value): self {
		$value = \is_nan($value)
			? 'NAN' // coercing NAN to string normally triggers a warning
			: (string)$value; // INF or -INF

		return new self("Expected floating point value to be finite, not `$value`");
	}

	/** @since 1.0 */
	public static function forNumberOutOfRange(float|int $value, float|int $min, float|int $max): self {
		return new self("Expected number to be in range [$min..$max], not $value");
	}

}
