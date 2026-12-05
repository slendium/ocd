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
final class String_ implements Type, Type\CharacterLimited, Type\Defaultable {

	/** @since 1.0 */
	const int DEFAULT_CHARACTER_LIMIT = 150;

	/** @since 1.0 */
	const string ENCODE_DEFAULT = '';

	private static self $instance;

	#[Override]
	public final readonly Type\StorageClass $storageClass = Type\StorageClass::UnicodeString;

	/** @internal */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

	/** @since 1.0 */
	public static function restoreValue(mixed $value): ?string {
		return match(true) {
			\is_string($value) => $value,
			\is_float($value) || \is_int($value) => (string)$value,
			$value instanceof Stringable => $value->__toString(),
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
		if ($value === null) {
			return self::ENCODE_DEFAULT;
		} else if (\is_string($value)) {
			return $this->ensureLimit($value);
		} else if (\is_float($value) || \is_int($value)) {
			return $this->ensureLimit((string)$value);
		} else if ($value instanceof Stringable) {
			return $this->ensureLimit($value->__toString());
		}
		return new Type\EncodeException('Expected a value that can be stringified, received a '.\get_debug_type($value));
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
