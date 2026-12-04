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
final class Int16 extends BaseInt {

	/** @since 1.0 */
	const int BYTES = 2;

	/** @since 1.0 */
	const int MINIMUM = -32768;

	/** @since 1.0 */
	const int MAXIMUM = 32767;

	#[Override]
	public readonly int $bytes = self::BYTES;

	#[Override]
	public readonly bool $isUnsigned = false;

	#[Override]
	protected function encodeInt(int $value): Type\EncodeException|int {
		return $value < self::MINIMUM || $value > self::MAXIMUM
			? Type\EncodeException::forNumberOutOfRange($value, self::MINIMUM, self::MAXIMUM)
			: $value;
	}

}
