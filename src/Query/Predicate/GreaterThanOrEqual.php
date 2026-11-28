<?php

namespace Slendium\Ocd\Query\Predicate;

use DateTimeInterface;
use Override;

use Slendium\Ocd\Query\Predicate;
use Slendium\Ocd\Query\PredicateVisitor;
use Slendium\Ocd\Query\SymmetricalBinaryOperator;
use Slendium\Ocd\Query\ValuePath;

/**
 * Evaluates to `true` if the left-hand-side is greater than or equal to the right-hand-side.
 *
 * @since 1.0
 * @implements SymmetricalBinaryOperator<ValuePath|DateTimeInterface|float|int>
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class GreaterThanOrEqual implements Predicate, SymmetricalBinaryOperator {

	/** @since 1.0 */
	public function __construct(

		#[Override]
		public ValuePath|DateTimeInterface|float|int $lhs,

		#[Override]
		public ValuePath|DateTimeInterface|float|int $rhs,

	) { }

	#[Override]
	public function accept(PredicateVisitor $visitor): mixed {
		return $visitor->visitGreaterThanOrEqual($this);
	}

}
