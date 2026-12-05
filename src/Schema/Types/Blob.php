<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use Override;

use Slendium\Ocd\Common\Blob as BlobValue;
use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class Blob implements Type, Type\ByteLimited {

	/** @since 1.0 */
	const DEFAULT_LIMIT = 16_777_215;

	private static self $instance;

	/** @var class-string */
	#[Override]
	public final readonly string $storageClass = BlobValue::class;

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

	#[Override]
	public function encode(mixed $value): BlobValue {
		throw new \Exception('Not implemented');
	}

	#[Override]
	public function restore(mixed $stored): bool {
		throw new \Exception('Not implemented');
	}

}
