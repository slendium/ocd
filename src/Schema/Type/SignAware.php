<?php

namespace Slendium\Ocd\Schema\Type;

/**
 * Can indicate whether the type is signed or unsigned.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface SignAware {

	/** @since 1.0 */
	public bool $isUnsigned { get; }

}
