<?php

namespace Slendium\Ocd;

use ArrayAccess;
use Countable;
use SortDirection;
use Traversable;

use Slendium\Ocd\Cursor\Filterable;
use Slendium\Ocd\Cursor\FirstFetchable;
use Slendium\Ocd\Cursor\Scrollable;
use Slendium\Ocd\Cursor\Sortable;
use Slendium\Ocd\Query\Ordering;
use Slendium\Ocd\Query\Predicate;
use Slendium\Ocd\Query\ValuePath;

/**
 * Contains methods for manipulating cursors.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class Cursor {

	/**
	 * @since 1.0
	 * @template T of Filterable
	 * @param T $source
	 * @return T
	 */
	public static function filter(Filterable $source, Predicate $filter): Filterable {
		$source->filter = $filter;
		return $source;
	}

	/**
	 * @since 1.0
	 * @template T of Scrollable
	 * @param T $source
	 * @param int<0,max> $skip
	 * @return T
	 */
	public static function skip(Scrollable $source, int $skip): Scrollable {
		$source->skip = $skip;
		return $source;
	}

	/**
	 * @since 1.0
	 * @template T of Scrollable
	 * @param T $source
	 * @param int<0,max> $limit
	 * @return T
	 */
	public static function limit(Scrollable $source, int $limit): Scrollable {
		$source->limit = $limit;
		return $source;
	}

	/**
	 * @since 1.0
	 * @template T of Scrollable
	 * @param T $source
	 * @param int<0,max> $skip
	 * @param int<0,max> $limit
	 * @return T
	 */
	public static function scroll(Scrollable $source, int $skip, int $limit): Scrollable {
		$source->skip = $skip;
		$source->limit = $limit;
		return $source;
	}

	/**
	 * Applies a sort order to the cursor.
	 * @since 1.0
	 * @see \Slendium\Ocd\Query\SortOrder
	 * @template T of Sortable
	 * @param T $source
	 * @param list<Ordering> $order
	 * @return T
	 */
	public static function sort(Sortable $source, array $order): Sortable {
		$source->order = $order;
		return $source;
	}

	/**
	 * Returns the first item in the cursor, using a fast path if available.
	 * @since 1.0
	 * @see FirstFetchable
	 * @param Traversable<ArrayAccess<non-empty-string,mixed>&Countable&Traversable<non-empty-string,mixed>>&Scrollable $source
	 * @return (ArrayAccess<non-empty-string,mixed>&Countable&Traversable<non-empty-string,mixed>)|null
	 */
	public static function first(Traversable&Scrollable $source): (ArrayAccess&Countable&Traversable)|null {
		if ($source instanceof FirstFetchable) {
			return $source->fetchFirst();
		}

		$oldLimit = $source->limit;
		$source->limit = 1;

		$first = null;
		foreach ($source as $doc) {
			$first = $doc;
			break;
		}

		$source->limit = $oldLimit;
		return $first;
	}

	/** @codeCoverageIgnore */
	private function __construct() { }

}
