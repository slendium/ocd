<?php

namespace Slendium\OcdTests\Unit\Entity\SchemaAssemblerTest;

use Attribute;
use Override;

use Slendium\Ocd\Schema\Type;

/**
 * A mockable string type that decouples the SchemaAssembler tests from the default implementation.
 *
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class MockStringType implements Type, Type\Defaultable {

	#[Override]
	public readonly Type\StorageClass $storageClass = Type\StorageClass::UnicodeString;

	public function __construct(

		public string $encodeDefault = '',

	) { }

	#[Override]
	public function isDefault(mixed $value): bool {
		return $value === $this->encodeDefault;
	}

	#[Override]
	public function getDefault(): string {
		return $this->encodeDefault;
	}

	#[Override]
	public function encode(mixed $value): Type\EncodeException|string {
		return \is_string($value)
			? $value
			: new Type\EncodeException('Only accepting strings');
	}

	#[Override]
	public function restore(mixed $stored): ?string {
		return \is_string($stored)
			? $stored
			: null;
	}


}
