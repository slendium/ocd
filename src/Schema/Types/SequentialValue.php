<?php

namespace Slendium\Ocd\Schema\Types;

use Override;

use Slendium\Ocd\Entity\SequentialValue as SequentialValueValue;
use Slendium\Ocd\Schema\Type;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class SequentialValue implements Type {

	private static self $instance;

	/** @var class-string */
	#[Override]
	public final readonly string $storageClass = SequentialValueValue::class;

	public static function instance(): self {
		return self::$instance ??= new self;
	}

	private function __construct() { }

	#[Override]
	public function encode(mixed $input): SequentialValueValue {
		return SequentialValueValue::generate();
	}

	#[Override]
	public function restore(mixed $stored): string {
		throw new \Exception('Not implemented');
	}

}
