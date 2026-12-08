<?php

namespace Slendium\Ocd\Schema\Type;

/**
 * The primary storage formats any database implementation is required to support that are not represented
 * by any class or interface.
 *
 * Note that implementations are also required to support any `DateTimeInterface`, `BackedEnum`,
 * {@see \Slendium\Ocd\Common\ByteStream}, {@see \Slendium\Ocd\Entity\SequentialValue} and
 * {@see \Slendium\Ocd\Entity\UniqueIdentifier}.
 *
 * @since 1.0
 * @see \Slendium\Ocd\Schema\Type::$storageClass
 * @author C. Fahner
 * @copyright Slendium 2026
 */
enum StorageClass {

	/**
	 * Structured data stored as a dictionary / hash map.
	 *
	 * Translates to a JSON object on SQL databases that support it.
	 *
	 * @since 1.0
	 */
	case Dictionary;

	/**
	 * Structured data stored as a list / array.
	 *
	 * Translates to a JSON array on SQL databases that support it.
	 *
	 * @since 1.0
	 */
	case List;

	/**
	 * A string of characters, assumed to be encoded as utf-8 by default.
	 * @since 1.0
	 */
	case String;

	/**
	 * IEEE 754 32 or 64 bit floating point numbers, except `INF` or `NAN`.
	 * @since 1.0
	 */
	case Float;

	/**
	 * Signed or unsigned integers in sizes ranging from 1 to 8 bytes.
	 * @since 1.0
	 */
	case Int;

	/** @since 1.0 */
	case Bool;

}
