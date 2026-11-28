<?php

namespace Slendium\Ocd;

use SortDirection;

use Slendium\Ocd\Cursor\Filterable;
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

	/** @codeCoverageIgnore */
	private function __construct() { }

}
