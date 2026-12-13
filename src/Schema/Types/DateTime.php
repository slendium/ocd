<?php

namespace Slendium\Ocd\Schema\Types;

use Attribute;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Override;

use Slendium\Ocd\Schema\Type;

/**
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_PARAMETER)]
final class DateTime implements Type {

	private const string MONGODB_DATETIME = 'MongoDB\BSON\UTCDateTimeInterface';

	/** Used by at least MariaDB and SQLite. */
	private const string FORMAT_YMDHISV = 'Y-m-d H:i:s.v';

	private const string FORMAT_POSTGRESQL = 'Y-m-d H:i:s P';

	private static self $instance;

	/** @var class-string<DateTimeImmutable> */
	#[Override]
	public final readonly string $storageClass = DateTimeImmutable::class;

	/**
	 * @since 1.0
	 * @return ($stored is DateTimeInterface|numeric-string|float|int ? DateTimeImmutable : ?DateTimeImmutable)
	 */
	public static function restoreValue(mixed $stored): ?DateTimeImmutable {
		return match(true) {
			\is_int($stored) || \is_float($stored) => DateTimeImmutable::createFromTimestamp($stored),
			\is_string($stored) => \is_numeric($stored)
				? DateTimeImmutable::createFromTimestamp((float)$stored)
				: self::restoreFromString($stored),
			$stored instanceof DateTimeImmutable => $stored,
			$stored instanceof DateTimeInterface => DateTimeImmutable::createFromInterface($stored),
			// @codeCoverageIgnoreStart
			\class_exists(self::MONGODB_DATETIME) && \is_a($stored, self::MONGODB_DATETIME) // @phpstan-ignore-line
				=> self::assumeDateTimeImmutable($stored->toDateTimeImmutable()),
			// @codeCoverageIgnoreEnd
			default => null
		};
	}

	/** @internal */
	public static function instance(): self {
		return self::$instance ??= new self;
	}

	/** @return ($value is DateTimeInterface|float|int ? DateTimeInterface : Type\EncodeException|DateTimeInterface) */
	#[Override]
	public function encode(mixed $value): Type\EncodeException|DateTimeInterface {
		return match(true) {
			$value instanceof DateTimeInterface => $value,
			\is_int($value) || \is_float($value) => DateTimeImmutable::createFromTimestamp($value),
			// @codeCoverageIgnoreStart
			\class_exists(self::MONGODB_DATETIME) && \is_a($value, self::MONGODB_DATETIME) // @phpstan-ignore-line
				=> self::assumeDateTimeImmutable($value->toDateTimeImmutable()),
			// @codeCoverageIgnoreEnd
			default => Type\EncodeException::forUnexpectedType($value, [ 'DateTimeInterface', 'int', 'float' ])
		};
	}

	/** @return ($stored is DateTimeInterface|numeric-string|float|int ? DateTimeImmutable : ?DateTimeImmutable) */
	#[Override]
	public function restore(mixed $stored): ?DateTimeImmutable {
		return self::restoreValue($stored);
	}

	private static function restoreFromString(string $input): ?DateTimeImmutable {
		$utc = new DateTimeZone('UTC');
		$date = DateTimeImmutable::createFromFormat(self::FORMAT_YMDHISV, $input, $utc);

		if ($date === false) {
			$postgresInput = \strlen($input) === \strlen('0000-00-00 00:00:00+00')
				? $input.':00'
				: $input;
			$date = DateTimeImmutable::createFromFormat(self::FORMAT_POSTGRESQL, $postgresInput, $utc);
		}

		return $date !== false
			? $date
			: null;
	}

	/** @codeCoverageIgnore */
	private static function assumeDateTimeImmutable(mixed $passThrough): DateTimeImmutable {
		return $passThrough; // @phpstan-ignore return.type
	}

}
