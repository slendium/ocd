<?php

namespace Slendium\Ocd\Query;

use SortDirection;

/**
 * Convenience methods for producing sort order lists (ie. `list<Ordering>`'s).
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class SortOrder {

	/**
	 * Creates a sort order from a map of field names and sort directions.
	 * @since 1.0
	 * @param array<non-empty-string,SortDirection> $order
	 * @return list<Ordering>
	 */
	public static function fromMap(array $order): array {
		$sortOrder = [ ];
		foreach ($order as $field => $direction) {
			$sortOrder[] = new Ordering(new ValuePath([ $field ]), $direction);
		}
		return $sortOrder;
	}

	/**
	 * Creates a sort order for a single field in ascending direction.
	 * @since 1.0
	 * @param non-empty-string $field
	 * @return non-empty-list<Ordering>
	 */
	public static function forFieldAsc(string $field): array {
		return self::forField($field, SortDirection::Ascending);
	}

	/**
	 * Creates a sort order for a single field in descending direction.
	 * @since 1.0
	 * @param non-empty-string $field
	 * @return non-empty-list<Ordering>
	 */
	public static function forFieldDesc(string $field): array {
		return self::forField($field, SortDirection::Descending);
	}

	/**
	 * Creates a sort order for a single field.
	 * @since 1.0
	 * @param non-empty-string $field
	 * @return non-empty-list<Ordering>
	 */
	public static function forField(string $field, SortDirection $direction): array {
		return [ new Ordering(new ValuePath([ $field ]), $direction) ];
	}

	/** @codeCoverageIgnore */
	private function __construct() { }

}
