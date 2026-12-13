<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use Override;
use Stringable;

use Slendium\Ocd\Common\Blob;
use Slendium\Ocd\Common\ByteStream;
use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class Binary implements Type, Type\ByteLimited {

	/** @since 1.0 */
	const DEFAULT_LIMIT = 16_777_215;

	private static self $instance;

	/** @var class-string */
	#[Override]
	public final readonly string $storageClass = ByteStream::class;

	/**
	 * @since 1.0
	 * @return ($stored is ByteStream|Stringable|string ? ByteStream : null)
	 */
	public static function restoreValue(mixed $stored): ?ByteStream {
		return match(true) {
			\is_string($stored) => new Blob($stored),
			$stored instanceof Stringable => Blob::fromStringable($stored),
			$stored instanceof ByteStream => $stored,
			default => null
		};
	}

	/** @internal */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

	/** @since 1.0 */
	public function __construct(

		/** @var int<1,max> */
		#[Override]
		public readonly int $byteLimit = self::DEFAULT_LIMIT,

	) { }

	/** @return ($value is ByteStream|Stringable|string|null ? ByteStream : Type\EncodeException) */
	#[Override]
	public function encode(mixed $value): Type\EncodeException|ByteStream {
		return match(true) {
			\is_string($value) => $this->encodeStream(new Blob($value)),
			$value instanceof ByteStream => $this->encodeStream(new CheckedByteStream($value)),
			$value instanceof Stringable => $this->encodeStream(new Blob($value->__toString())),
			$value === null => new Blob(''),
			default => Type\EncodeException::forUnexpectedType($value, [ 'ByteStream', 'Stringable', 'string', 'null' ])
		};
	}

	/** @return ($stored is ByteStream|Stringable|string ? ByteStream : null) */
	#[Override]
	public function restore(mixed $stored): ?ByteStream {
		return self::restoreValue($stored);
	}

	private function encodeStream(ByteStream $stream): Type\EncodeException|ByteStream {
		return $stream->length > $this->byteLimit
			? new Type\EncodeException("Expected binary value of at most {$this->byteLimit} bytes, {$stream->length} bytes given")
			: $stream;
	}

}
