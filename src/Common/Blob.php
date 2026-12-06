<?php

namespace Slendium\Ocd\Common;

use IteratorAggregate;
use Override;
use ReflectionClass;
use Stringable;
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

	/**
	 * Creates a lazy ghost blob from a `Stringable`, not touching the `Stringable` until the blob
	 * is actually used.
	 * @since 1.0
	 */
	public static function fromStringable(Stringable $stringable): self {
		return new ReflectionClass(__CLASS__)->newLazyGhost(function(self $obj) use ($stringable) {
			$obj->__construct($stringable->__toString());
		});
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
