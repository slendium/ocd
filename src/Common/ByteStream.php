<?php

namespace Slendium\Ocd\Common;

use Traversable;

/**
 * Generic binary data that can be streamed in parts.
 *
 * All byte streams for the purposes of this library are finite.
 *
 * @since 1.0
 * @extends Traversable<non-empty-string>
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface ByteStream extends Traversable {

	/**
	 * The total length of the stream in bytes.
	 * @since 1.0
	 * @var int<0,max>
	 */
	public int $length { get; }

}
