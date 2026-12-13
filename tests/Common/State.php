<?php

namespace Slendium\OcdTests\Common;

use Slendium\Ocd\Schema;

/**
 * Dummy state object which provides its own schema implementation.
 *
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Schema\Type\ImplementationProvider(static function() { return StateType::instance(); })]
final readonly class State {

	public function __construct(

		public bool $flag1,

		public bool $flag2,

		/** @var int<0,63> */
		public int $value,

	) { }

}
