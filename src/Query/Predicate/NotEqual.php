<?php

namespace Slendium\Ocd\Query\Predicate;

use BackedEnum;
use DateTimeInterface;
use Override;

use Slendium\Ocd\Query\Predicate;
use Slendium\Ocd\Query\PredicateVisitor;
use Slendium\Ocd\Query\SymmetricalBinaryOperator;
use Slendium\Ocd\Query\ValuePath;

/**
 * Evaluates to `true` if both sides are not equal to each other, both in type and value.
 *
 * @since 1.0
 * @implements SymmetricalBinaryOperator<ValuePath|DateTimeInterface|BackedEnum|string|float|int|bool|null>
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class NotEqual implements Predicate, SymmetricalBinaryOperator {

	/** @since 1.0 */
	public function __construct(

		#[Override]
		public ValuePath|DateTimeInterface|BackedEnum|string|float|int|bool|null $lhs,

		#[Override]
		public ValuePath|DateTimeInterface|BackedEnum|string|float|int|bool|null $rhs,

	) { }

	#[Override]
	public function accept(PredicateVisitor $visitor): mixed {
		return $visitor->visitNotEqual($this);
	}

}
