<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use Override;

use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class Bool_ implements Type, Type\Defaultable {

	/** @since 1.0 */
	const false ENCODE_DEFAULT = false;

	private static self $instance;

	#[Override]
	public final readonly Type\StorageClass $storageClass = Type\StorageClass::Bool;

	/** @since 1.0 */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

	/** @since 1.0 */
	public static function restoreValue(mixed $stored): ?bool {
		return match(true) {
			\is_bool($stored) => $stored,
			\is_int($stored) => $stored !== 0,
			\is_string($stored) => $stored !== '0' && $stored !== '',
			default => null
		};
	}

	#[Override]
	public function encode(mixed $value): Type\EncodeException|bool {
		return match(true) {
			\is_bool($value) => $value,
			$value === null => self::ENCODE_DEFAULT,
			default => new Type\EncodeException('Expected value to be ?bool, not '.\get_debug_type($value))
		};
	}

	#[Override]
	public function restore(mixed $stored): ?bool {
		return self::restoreValue($stored);
	}

	#[Override]
	public function isDefault(mixed $value): bool {
		return $value === self::ENCODE_DEFAULT;
	}

	#[Override]
	public function getDefault(): bool {
		return self::ENCODE_DEFAULT;
	}

}
