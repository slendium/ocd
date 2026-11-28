<?php

namespace Slendium\Ocd\Query;

/**
 * Implemented by any query operator that has two operands: the left-hand and right-hand side.
 * They must be of the same type and their order should not matter.
 *
 * @since 1.0
 * @template TValue
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface SymmetricalBinaryOperator {

	/**
	 * @since 1.0
	 * @var TValue
	 */
	public mixed $lhs { get; }

	/**
	 * @since 1.0
	 * @var TValue
	 */
	public mixed $rhs { get; }

}
