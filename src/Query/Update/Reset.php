<?php

namespace Slendium\Ocd\Query\Update;

use Override;

use Slendium\Ocd\Query\Update;
use Slendium\Ocd\Query\UpdateVisitor;
use Slendium\Ocd\Query\ValuePath;

/**
 * Resets a field.
 *
 * Where possible this operation will remove the field entirely.
 * If it is a top-level field in an SQL-based database, the field will be set to the default value.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class Reset implements Update {

	/** @since 1.0 */
	public function __construct(

		/** @since 1.0 */
		public ValuePath $path,

	) { }

	#[Override]
	public function accept(UpdateVisitor $visitor): mixed {
		return $visitor->visitReset($this);
	}

}
