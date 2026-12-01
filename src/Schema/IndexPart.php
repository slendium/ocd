<?php

namespace Slendium\Ocd\Schema;

use SortDirection;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class IndexPart {

	/** @since 1.0 */
	public function __construct(

		/** @since 1.0 */
		public string $field,

		/** @since 1.0 */
		public ?SortDirection $direction,

	) { }

}
