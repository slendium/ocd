<?php

namespace Slendium\Ocd\Common;

use IteratorAggregate;
use Override;
use Traversable;

/**
 * A read-only, in-memory binary blob.
 *
 * @since 1.0
 * @implements IteratorAggregate<int,non-empty-string>
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class Blob implements ByteStream, IteratorAggregate {

	#[Override]
	public int $length {
		get => \strlen($this->bytes);
	}

	/** @since 1.0 */
	public function __construct(

		/** @since 1.0 */
		public readonly string $bytes,

	) { }

	#[Override]
	public function getIterator(): Traversable {
		if ($this->bytes !== '') {
			yield $this->bytes;
		}
	}

}
