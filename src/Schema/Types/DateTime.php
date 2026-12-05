<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use DateTimeImmutable;
use Override;

use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class DateTime implements Type {

	private static self $instance;

	/** @var class-string */
	#[Override]
	public final readonly string $storageClass = DateTimeImmutable::class;

	/** @internal */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

	#[Override]
	public function encode(mixed $value): DateTimeImmutable {
		throw new \Exception('Not implemented.');
	}

	#[Override]
	public function restore(mixed $stored): string {
		throw new \Exception('Not implemented.');
	}

}
