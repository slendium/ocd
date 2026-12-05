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
	 * Structured data stored as objects and/or arrays, such as JSON data.
	 * @since 1.0
	 */
	case Structured;

	/**
	 * A string of utf-8 characters.
	 * @since 1.0
	 */
	case UnicodeString;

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
