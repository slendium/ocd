<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use Override;

use Slendium\Ocd\Schema\Type;

/**
 * A finite, 64 bits IEEE 754 floating point type.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class Float64 extends BaseFloat {

	/** @since 1.0 */
	const int BYTES = 8;

	#[Override]
	public readonly int $bytes = self::BYTES;

}
