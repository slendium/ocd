<?php

namespace Slendium\Ocd\Common;

use Traversable;

/**
 * Generic binary data.
 *
 * @since 1.0
 * @extends Traversable<non-empty-string>
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface ByteStream extends Traversable {

	/**
	 * The total length of the stream in bytes, if known.
	 * @since 1.0
	 * @var ?int<0,max>
	 */
	public ?int $length { get; }

}
