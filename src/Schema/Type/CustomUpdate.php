<?php

namespace Slendium\Ocd\Schema\Type;

use Slendium\Ocd\Query\Update;

/**
 * Allows types to specify custom update behavior.
 *
 * The default update behavior is to encode the value and return an {@see Update\Set} statement if
 * encoding succeeded, otherwise returning the {@see EncodeException}.
 *
 * The type may also return updates for fields other than the one associated with the type.
 * It is up to the application/framework whether or not to allow this and how to handle violations.
 *
 * Applications/frameworks can use {@see TypeInfo::getUpdateGenerator()}, which returns a function
 * that either implements the default update behavior or the custom update behavior depending on the
 * given type instance.
 *
 * ## Example
 *
 * Prevent replacing the entire object of a structured field, setting/removing specific fields instead:
 *
 * ```php
 * class Map implements Type, Type\CustomUpdate {
 *
 * // #[Override] public function encode ...
 * // #[Override] public function restore ...
 *
 * 	#[Override]
 * 	public function generateUpdates(string $field, mixed $value): EncodeException|iterable {
 * 		$encoded = $this->encode($value);
 * 		return $encoded instanceof EncodeException
 * 			? $encoded
 * 			: $this->generateUpdatesForEncodedValue($field, $encoded);
 * 	}
 *
 * 	private function generateUpdatesForEncodedValue(string $field, array $encoded): iterable {
 * 		foreach ($encoded as $key => $value) {
 * 			$combinedPath = new ValuePath([ $field ], [ $key ]);
 * 			if ($value === null) {
 * 				yield new Update\Reset($combinedPath);
 * 			} else {
 * 				yield new Update\Set($combinedPath, $value);
 * 			}
 * 		}
 * 	}
 *
 * }
 * ```
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface CustomUpdate {

	/**
	 * @since 1.0
	 * @param non-empty-string $field
	 * @return EncodeException|iterable<Update>
	 */
	public function generateUpdates(string $field, mixed $value): EncodeException|iterable;

}
