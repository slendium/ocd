<?php

namespace Slendium\Ocd\Schema\Types;

use IteratorAggregate;
use Override;
use Traversable;

use Slendium\Ocd\Common\ByteStream;
use Slendium\Ocd\Common\ByteStreams;

/**
 * A wrapper for byte streams that has a fixed, once-requested length so that implementations with a
 * broken (or malicious) `$length` property can't exceed it during iteration once they provided it.
 *
 * @internal
 * @implements IteratorAggregate<int, non-empty-string>
 * @author C. Fahner
 * @copyright Slendium
 */
final readonly class CheckedByteStream implements ByteStream, IteratorAggregate {

	/** @var int<0,max> */
	#[Override]
	public int $length;

	public function __construct(private ByteStream $stream) {
		$this->length = $stream->length;
	}

	#[Override]
	public function getIterator(): Traversable {
		yield from ByteStreams::stream($this->stream, expectedLength: $this->length);
	}

}
