<?php

namespace Slendium\OcdTests\Common\Entities;

use Override;

use Slendium\Ocd\Entity;
use Slendium\OcdTests\Common\State;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class EntityWithTypedObjectField implements Entity {

	public function __construct(

		#[Override]
		public Entity\UniqueIdentifier $id,

		public State $state,

	) { }

}
