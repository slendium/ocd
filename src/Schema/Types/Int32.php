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
final class Int32 extends BaseInt {

	/** @since 1.0 */
	const int BYTES = 4;

	/** @since 1.0 */
	const int MINIMUM = -2147483648;

	/** @since 1.0 */
	const int MAXIMUM = 2147483647;

	private static self $instance;

	#[Override]
	public readonly int $bytes = self::BYTES;

	#[Override]
	public readonly bool $isUnsigned = false;

	/** @internal */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

	#[Override]
	protected function encodeInt(int $value): Type\EncodeException|int {
		return $value < self::MINIMUM || $value > self::MAXIMUM
			? Type\EncodeException::forNumberOutOfRange($value, self::MINIMUM, self::MAXIMUM)
			: $value;
	}

}
