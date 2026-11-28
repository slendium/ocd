<?php

namespace Slendium\OcdTests\Unit\Collection\Mocks;

use Override;

use Slendium\Ocd\Collection\SortableCommand;
use Slendium\Ocd\Query\Ordering;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class MockSortableWriteCommand extends MockWriteCommand implements SortableCommand {

	/** @var list<Ordering> */
	#[Override]
	public array $order = [ ];

}
