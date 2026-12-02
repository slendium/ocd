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
class ErrorableStringType implements Type {

	#[Override]
	public function encode(mixed $value): Type\EncodeException|string {
		throw new Exception('Not implemented');
	}

	#[Override]
	public function restore(mixed $stored): mixed {
		throw new Exception('Not implemented');
	}

}
