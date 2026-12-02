<?php

namespace Slendium\OcdTests\Unit\Schema\TypeInfoTest;

use Exception;
use Override;

use Slendium\Ocd\Schema\Type;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class DualUnionType implements Type {

	#[Override]
	public function encode(mixed $value): float|int {
		throw new Exception('Not implemented');
	}

	#[Override]
	public function restore(mixed $stored): mixed {
		throw new Exception('Not implemented');
	}

}
