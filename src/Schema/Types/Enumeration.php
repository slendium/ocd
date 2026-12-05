<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use BackedEnum;
use Override;

use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class Enumeration implements Type {

	/** @var class-string */
	#[Override]
	public final string $storageClass {
		get => $this->backedEnumClass;
	}

	/** @since 1.0 */
	public function __construct(

		/**
		 * @since 1.0
		 * @var class-string<BackedEnum>
		 */
		public readonly string $backedEnumClass,

	) { }

	#[Override]
	public function encode(mixed $value): BackedEnum {
		throw new \Exception('Not implemented.');
	}

	#[Override]
	public function restore(mixed $stored): string {
		throw new \Exception('Not implemented.');
	}

}
