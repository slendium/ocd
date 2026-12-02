<?php

namespace Slendium\Ocd\Schema;

use Slendium\Ocd\Common\Blob;

/**
 * Responsible for encoding input values into their equivalent database representations and vice versa.
 *
 * While input values could come directly from end users, schema types are intended to ensure that your
 * own code or third party plugins don't accidentally (or maliciously) leave the database in an invalid
 * state.
 *
 * Database implementations extract the storage type of a field by analyzing its schema type.
 * To specify a storage type, implementations must declare a return type for the {@see ::encode()} method.
 * The return type must be either a class, `array`, `string`, `float`, `int`, or `bool` and may be in
 * a union with {@see Type\EncodeException}, but all other DNF types are disallowed.
 *
 * Database implementations are free to reject any type except {@see \DateTimeInterface}, {@see \BackedEnum},
 * {@see \Slendium\Ocd\Common\Blob}, and the builtin types mentioned above.
 *
 * ## Storage optimizations
 *
 * A type may implement {@see Type\Defaultable} to save space in semi-structured or schemaless contexts.
 * When an input value encodes to the default value the field may be omitted altogether.
 *
 * The following type-specific optimization hints are also available to database implemenations:
 *
 * * Implement {@see Type\CharacterLimited} to limit the characters stored by a string type
 * * Implement {@see Type\ByteLimited} to limit the bytes stored by a binary blob type
 * * Implement {@see Type\Sized} to limit the bytes stored by numeric types
 * * Implement {@see Type\Unsigned} to optimize the space used by unsigned numeric values
 *
 * ## Custom updates
 *
 * Some types require custom update logic to work properly or to keep the document in a valid state.
 * These types can implement the {@see Type\CustomUpdate} interface.
 *
 * ## Example
 *
 * A schema type that only allows integers within a given range.
 *
 * ```php
 * class RangedInt implements Type, Type\Sized {
 *
 * 	#[Override]
 * 	public int $bytes {
 * 		get => $this->calculateOptimalSizeInBytes();
 * 	}
 *
 * 	public function __construct(private int $min, private int $max) { }
 *
 * 	#[Override]
 * 	public function encode(mixed $value): Type\EncodeException|int {
 * 		if (!\is_numeric($input)) {
 * 			return new Type\EncodeException('Expected value to be numeric');
 * 		}
 *
 * 		if (!\is_finite($input)) {
 * 			return new Type\EncodeException("Expected value to be finite, not `$input`");
 * 		}
 *
 * 		$input = (int)$input;
 * 		return $input >= $this->min && $input <= $this->max
 * 			? $input
 * 			: new Type\EncodeException("Expected value to be in range `{$this->min}..{$this->max}`, `$input` given");
 * 	}
 *
 * 	#[Override]
 * 	public function restore(mixed $stored): ?int {
 * 		$stored = \is_numeric($stored)
 * 			? (int)$stored
 * 			: null;
 * 		return \is_int($stored) && \is_finite($stored) && $stored >= $this->min && $stored <= $this->max
 * 			? $stored
 * 			: null;
 * 	}
 *
 * }
 * ```
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface Type {

	/**
	 * Encodes a value into its database representation.
	 *
	 * If the given value can't be encoded, an {@see Type\EncodeException} should be returned.
	 *
	 * @since 1.0
	 * @return object|array<mixed>|string|float|int|bool
	 */
	public function encode(mixed $value): object|array|string|float|int|bool;

	/**
	 * Restores a database representation as a usable value.
	 *
	 * May return `null` to indicate the value could not be restored.
	 *
	 * @since 1.0
	 */
	public function restore(mixed $stored): mixed;

}
