<?php

namespace Slendium\Ocd\Schema\Type;

/**
 * A type for which each value has a fixed size in bytes, such as floating point numbers or integers.
 *
 * If downsizing is necessary, ensure that the least significant bits are used.
 * For example, when given a PHP `int` (64-bits) that needs to fit in an 8-bit integer type, only the
 * least significant 8 bits from the `int` should be taken into consideration.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface Sized {

	/**
	 * @since 1.0
	 * @var int<1,max>
	 */
	public int $bytes { get; }

}
