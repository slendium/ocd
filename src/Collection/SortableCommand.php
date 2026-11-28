<?php

namespace Slendium\Ocd\Collection;

use Slendium\Ocd\Common\Command;
use Slendium\Ocd\Query\Ordering;

/**
 * A command that can be applied to documents in a specific order.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
interface SortableCommand extends Command {

	/**
	 * The order in which the command should be applied to documents.
	 * @since 1.0
	 * @var list<Ordering>
	 */
	public array $order { get; set; }

}
