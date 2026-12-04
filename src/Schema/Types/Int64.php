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
final class Int64 extends BaseInt {

	/** @since 1.0 */
	const int BYTES = 8;

	#[Override]
	public readonly int $bytes = self::BYTES;

	#[Override]
	public readonly bool $isUnsigned = false;

}
