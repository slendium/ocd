<?php

namespace Slendium\Ocd\Cursor;

use ArrayAccess;
use Countable;
use Traversable;

/**
 * A cursor-like object that has a fast path available to obtain the first item.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface FirstFetchable {

	/**
	 * Fetches the first document, if there is any.
	 * @since 1.0
	 * @return (ArrayAccess<non-empty-string,mixed>&Countable&Traversable<non-empty-string,mixed>)|null
	 */
	public function fetchFirst(): (ArrayAccess&Countable&Traversable)|null;

}
