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
final class UnsignedFloat extends BaseFloat {

	#[Override]
	public bool $isUnsigned {
		get => true;
	}

	// TODO reject negative values

}
