<?php

namespace Slendium\OcdTests\Unit\Schema\TypeInfoTest;

use DateTimeInterface;
use Exception;
use Override;

use Slendium\Ocd\Schema\Type;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class IntersectionType implements Type {

	#[Override]
	public function encode(mixed $value): Type\EncodeException&DateTimeInterface {
		throw new Exception('Not implemented');
	}

	#[Override]
	public function restore(mixed $stored): mixed {
		throw new Exception('Not implemented');
	}

}
