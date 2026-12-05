<?php

namespace Slendium\Ocd\Schema\Types;

use Override;

use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
abstract class BaseFloat implements Type, Type\Sized, Type\Defaultable {

	/** @since 1.0 */
	const float ENCODE_DEFAULT = 0.0;

	#[Override]
	public final readonly Type\StorageClass $storageClass = Type\StorageClass::Float;

	/** @since 1.0 */
	public static function restoreValue(mixed $stored): ?float {
		return match(true) {
			\is_float($stored) => $stored,
			\is_numeric($stored) => (float)$stored,
			default => null
		};
	}

	#[Override]
	public function encode(mixed $value): Type\EncodeException|float {
		return match(true) {
			\is_float($value) => $this->encodeFloat($value),
			\is_numeric($value) => $this->encodeFloat((float)$value),
			$value === null => self::ENCODE_DEFAULT,
			default => new Type\EncodeException('Expected numeric-string|float|int|null, not '.\get_debug_type($value))
		};
	}

	#[Override]
	public function restore(mixed $stored): ?float {
		return self::restoreValue($stored);
	}

	#[Override]
	public function isDefault(mixed $value): bool {
		return $value === self::ENCODE_DEFAULT;
	}

	#[Override]
	public function getDefault(): float {
		return self::ENCODE_DEFAULT;
	}

	/** @since 1.0 */
	protected function encodeFloat(float $value): Type\EncodeException|float {
		return \is_finite($value)
			? $this->encodeFiniteFloat($value)
			: Type\EncodeException::forNonFiniteFloat($value);
	}

	/** @since 1.0 */
	protected function encodeFiniteFloat(float $value): Type\EncodeException|float {
		return $value;
	}

}
