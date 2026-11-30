<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use Override;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class Int_ extends BaseInt {

	private static self $instance;

	#[Override]
	public bool $isUnsigned {
		get => false;
	}

	/** @internal */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

}
