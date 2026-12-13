<?php

namespace Slendium\OcdTests\Common;

use Override;

use Slendium\Ocd\Schema\Type;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class StateType implements Type, Type\Sized {

	private static self $instance;

	#[Override]
	public readonly Type\StorageClass $storageClass = Type\StorageClass::Int;

	#[Override]
	public readonly int $bytes = 1;

	public static function instance(): self {
		return self::$instance ??= new self;
	}

	private function __construct() { }

	#[Override]
	public function encode(mixed $value): int {
		return match(true) {
			$value instanceof State => self::encodeState($value),
			\is_int($value) => $value,
			default => 0,
		};
	}

	#[Override]
	public function restore(mixed $stored): State {
		return \is_int($stored)
			? self::restoreFromInt($stored)
			: new State(false, false, 0);
	}

	private static function encodeState(State $state): int {
		$value = $state->value;
		if ($state->flag1) {
			$value += 1 << 7;
		}
		if ($state->flag2) {
			$value += 1 << 6;
		}
		return $value;
	}

	private static function restoreFromInt(int $value): State {
		return new State(
			flag1: !!($value & (1<<7)),
			flag2: !!($value & (1<<6)),
			value: $value & 0x3f
		);
	}

}
