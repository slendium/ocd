<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use Override;
use Stringable;

use Slendium\Ocd\Entity\UniqueIdentifier as UniqueIdentifierValue;
use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class UniqueIdentifier implements Type {

	private static self $instance;

	/** @var class-string<UniqueIdentifierValue> */
	#[Override]
	public final readonly string $storageClass = UniqueIdentifierValue::class;

	/**
	 * @since 1.0
	 * @return ($stored is UniqueIdentifierValue|Stringable|string ? UniqueIdentifierValue : null)
	 */
	public static function restoreValue(mixed $stored): ?UniqueIdentifierValue {
		return match(true) {
			\is_string($stored) || $stored instanceof Stringable => new UniqueIdentifierValue($stored),
			\is_int($stored) => new UniqueIdentifierValue((string)$stored),
			$stored instanceof UniqueIdentifierValue => $stored, // @phpstan-ignore instanceof.alwaysFalse (bug?)
			default => null
		};
	}

	/** @internal */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

	#[Override]
	public function encode(mixed $input): UniqueIdentifierValue {
		return UniqueIdentifierValue::generate();
	}

	#[Override]
	public function restore(mixed $stored): ?UniqueIdentifierValue {
		return self::restoreValue($stored);
	}

}
