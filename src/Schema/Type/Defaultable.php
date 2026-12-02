<?php

namespace Slendium\Ocd\Schema\Type;

/**
 * A type with a default database representation other than `null`.
 *
 * Changing the default representation value requires updating all existing documents where a field was
 * omitted due to it being the default.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface Defaultable {

	/**
	 * Checks if the given stored value is the default value.
	 *
	 * This check may be used by either schemaless database implementations or when in the context of
	 * a structured field (such as a JSON column) to omit the field from the structure altogether,
	 * saving storage space.
	 *
	 * @since 1.0
	 */
	public function isDefault(mixed $value): bool;

	/**
	 * Returns the default database representation.
	 *
	 * Passing the returned value to {@see \Slendium\Ocd\Schema\Type::restore()} must result in the
	 * PHP-equivalent of the default value.
	 *
	 * @since 1.0
	 * @return object|array<mixed>|string|float|int|bool
	 */
	public function getDefault(): object|array|string|float|int|bool;

}
