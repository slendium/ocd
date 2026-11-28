<?php

namespace Slendium\Ocd\Query;

use SortDirection;

/**
 * An ordering of the values at a given path.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class Ordering {

	/** @since 1.0 */
	public function __construct(

		/** @since 1.0 */
		public ValuePath $path,

		/** @since 1.0 */
		public SortDirection $direction,

	) { }

}
