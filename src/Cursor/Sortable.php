<?php

namespace Slendium\Ocd\Cursor;

use Slendium\Ocd\Query\Ordering;

/**
 * Allows reordering the items in a cursor-like object.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface Sortable {

	/**
	 * The desired sort order of the items in the cursor.
	 *
	 * Items are primarily sorted according to the first ordering in the list.
	 * The remainder of orderings are then used as tie-breakers.
	 *
	 * @since 1.0
	 * @var list<Ordering>
	 */
	public array $order { get; set; }

}
