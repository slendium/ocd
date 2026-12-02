<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use Override;

use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class Bool_ implements Type, Type\Defaultable {

	/** @since 1.0 */
	const false ENCODE_DEFAULT = false;

	private static self $instance;

	/** @since 1.0 */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

	#[Override]
	public function encode(mixed $value): bool {
		throw new \Exception('Not implemented');
	}

	#[Override]
	public function restore(mixed $stored): bool {
		throw new \Exception('Not implemented');
	}

	#[Override]
	public function isDefault(mixed $value): bool {
		return $value === self::ENCODE_DEFAULT;
	}

	#[Override]
	public function getDefault(): bool {
		return self::ENCODE_DEFAULT;
	}

}
