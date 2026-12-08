<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use Override;

use Slendium\Ocd\Entity\SequentialValue as SequentialValueValue;
use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class SequentialValue implements Type {

	private static self $instance;

	/** @var class-string */
	#[Override]
	public final readonly string $storageClass = SequentialValueValue::class;

	/**
	 * @since 1.0
	 * @return ($stored is int<1,max> ? SequentialValueValue : ?SequentialValueValue)
	 */
	public static function restoreValue(mixed $stored): ?SequentialValueValue {
		return match(true) {
			\is_int($stored) && $stored >= 1 => new SequentialValueValue($stored),
			\is_float($stored) && $stored >= 1
				|| \is_string($stored) && \is_numeric($stored)
					=> self::restoreIfAtLeast1((int)$stored),
			default => null
		};
	}

	private static function restoreIfAtLeast1(int $value): ?SequentialValueValue {
		return $value >= 1
			? new SequentialValueValue($value)
			: null;
	}

	/** @internal */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

	#[Override]
	public function encode(mixed $input): SequentialValueValue {
		return SequentialValueValue::generate();
	}

	#[Override]
	public function restore(mixed $stored): ?SequentialValueValue {
		return self::restoreValue($stored);
	}

}
