<?php

namespace Slendium\Ocd\Schema\Types;

use Override;

use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
abstract class BaseInt implements Type, Type\Sized, Type\Defaultable, Type\SignAware {

	/** @since 1.0 */
	const int SIZE_INT8 = 1;

	/** @since 1.0 */
	const int SIZE_INT16 = 2;

	/** @since 1.0 */
	const int SIZE_INT32 = 4;

	/** @since 1.0 */
	const int SIZE_INT64 = 8;

	/** @since 1.0 */
	const int ENCODE_DEFAULT = 0;

	/** @since 1.0 */
	public function restoreValue(mixed $stored): ?int {
		return match(true) {
			\is_int($stored) => $stored,
			\is_numeric($stored) => (int)$stored,
			default => null
		};
	}

	#[Override]
	public function encode(mixed $value): Type\EncodeException|int {
		return match(true) {
			\is_int($value) => $this->encodeInt($value),
			\is_float($value) => \is_finite($value)
				? $this->encodeInt((int)$value)
				: Type\EncodeException::forNonFiniteFloat($value),
			\is_numeric($value) => $this->encodeInt((int)$value),
			$value === null => self::ENCODE_DEFAULT,
			default => new Type\EncodeException('Expected numeric-string|float|int|null, not '.\get_debug_type($value))
		};
	}

	#[Override]
	public function restore(mixed $stored): ?int {
		return self::restoreValue($stored);
	}

	#[Override]
	public function isDefault(mixed $value): bool {
		return $value === self::ENCODE_DEFAULT;
	}

	#[Override]
	public function getDefault(): int {
		return self::ENCODE_DEFAULT;
	}

	/** @since 1.0 */
	protected function encodeInt(int $value): Type\EncodeException|int {
		return $value;
	}

}
