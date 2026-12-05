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
final class Map implements Type, Type\Defaultable {

	/** @since 1.0 */
	const array ENCODE_DEFAULT = [ ];

	#[Override]
	public final readonly Type\StorageClass $storageClass = Type\StorageClass::Structured;

	/** @return array<mixed> */
	#[Override]
	public function encode(mixed $value): array {
		throw new \Exception('Not implemented.');
	}

	/** @return array<mixed> */
	#[Override]
	public function restore(mixed $stored): array {
		throw new \Exception('Not implemented.');
	}

	#[Override]
	public function isDefault(mixed $value): bool {
		return \is_array($value) && empty($value);
	}

	/** @return array<mixed> */
	#[Override]
	public function getDefault(): array {
		return self::ENCODE_DEFAULT;
	}

}
