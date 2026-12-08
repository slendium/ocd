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
class Enumeration implements Type {

	/** @var list<non-empty-string> */
	private array $encodables {
		get => $this->get_encodables();
	}

	/**
	 * @since 1.0
	 * @template T of BackedEnum
	 * @param class-string<T> $enumClass
	 * @return ($stored is T ? T : ?T)
	 */
	public static function restoreValue(string $enumClass, mixed $stored): ?BackedEnum {
		return match(true) {
			\is_string($stored) || \is_int($stored) => [ $enumClass, 'tryFrom' ]($stored),
			$stored instanceof $enumClass => $stored,
			default => null
		};
	}

	/** @since 1.0 */
	public function __construct(

		/** @var class-string<BackedEnum> */
		#[Override]
		public final readonly string $storageClass,

	) { }

	#[Override]
	public function encode(mixed $value): Type\EncodeException|BackedEnum {
		return match(true) {
			$value instanceof $this->storageClass => $value,
			\is_string($value) || \is_int($value) => [ $this->storageClass, 'tryFrom' ]($value)
				?? Type\EncodeException::forUnexpectedType($value, $this->encodables),
			default => Type\EncodeException::forUnexpectedType($value, $this->encodables)
		};
	}

	#[Override]
	public function restore(mixed $stored): ?BackedEnum {
		return self::restoreValue($this->storageClass, $stored);
	}

	/** @return list<non-empty-string> */
	private function get_encodables(): array {
		return [ $this->storageClass, 'cases']()
			|> \array_map(self::formatCaseForDebugging(?), ?);
	}

	/** @return non-empty-string */
	private static function formatCaseForDebugging(BackedEnum $case): string {
		return (string)$case->value
			|> \str_replace("'", "\\'", ?)
			|> (fn($x) => "'$x'");
	}

}
