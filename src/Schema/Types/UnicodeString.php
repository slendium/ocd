<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use Override;
use Stringable;

use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class UnicodeString implements Type, Type\CharacterLimited, Type\Defaultable {

	/** @since 1.0 */
	const int DEFAULT_CHARACTER_LIMIT = 150;

	/** @since 1.0 */
	const string ENCODE_DEFAULT = '';

	private static self $instance;

	#[Override]
	public final readonly Type\StorageClass $storageClass = Type\StorageClass::String;

	/** @internal */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

	/**
	 * @since 1.0
	 * @return ($stored is Stringable|string|float|int ? string : null)
	 */
	public static function restoreValue(mixed $stored): ?string {
		return match(true) {
			\is_string($stored) => $stored,
			\is_float($stored) || \is_int($stored) => (string)$stored,
			$stored instanceof Stringable => $stored->__toString(),
			default => null
		};
	}

	/** @since 1.0 */
	public function __construct(

		/** @var int<1,max> */
		#[Override]
		public readonly int $characterLimit = self::DEFAULT_CHARACTER_LIMIT,

	) { }

	#[Override]
	public function encode(mixed $value): Type\EncodeException|string {
		return match(true) {
			$value === null => self::ENCODE_DEFAULT,
			\is_string($value) => $this->ensureLimit($value),
			\is_float($value) || \is_int($value) => $this->ensureLimit((string)$value),
			$value instanceof Stringable => $this->ensureLimit($value->__toString()),
			default => Type\EncodeException::forUnexpectedType($value, [ 'Stringable', 'string', 'float', 'int', 'null' ])
		};
	}

	#[Override]
	public function restore(mixed $stored): ?string {
		return self::restoreValue($stored);
	}

	#[Override]
	public function isDefault(mixed $value): bool {
		return $value === self::ENCODE_DEFAULT;
	}

	#[Override]
	public function getDefault(): string {
		return self::ENCODE_DEFAULT;
	}

	private function ensureLimit(string $value): Type\EncodeException|string {
		return \mb_strlen($value) > $this->characterLimit
			? new Type\EncodeException("Expected string not to exceed character limit ({$this->characterLimit})")
			: $value;
	}

}
