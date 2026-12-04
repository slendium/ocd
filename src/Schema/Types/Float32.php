<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use Override;

use Slendium\Ocd\Schema\Type;

/**
 * A finite, 32 bits IEEE 754 floating point type.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class Float32 extends BaseFloat {

	/** @since 1.0 */
	const int BYTES = 4;

	private static self $instance;

	#[Override]
	public readonly int $bytes = self::BYTES;

	/** @internal */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

	/** @internal */
	public static function minimum(): float {
		// @phpstan-ignore offsetAccess.nonOffsetAccessible, return.type
		return \unpack('f', \pack('i', 0xFF7FFFFF))[1];
	}

	/** @internal */
	public static function maximum(): float {
		// @phpstan-ignore offsetAccess.nonOffsetAccessible, return.type
		return \unpack('f', \pack('i', 0x7F7FFFFF))[1];
	}

	#[Override]
	protected function encodeFiniteFloat(float $value): Type\EncodeException|float {
		return $value < self::minimum() || $value > self::maximum()
			? Type\EncodeException::forNumberOutOfRange($value, self::minimum(), self::maximum())
			: $value;
	}

}
