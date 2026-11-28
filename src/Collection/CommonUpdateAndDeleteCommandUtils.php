<?php

namespace Slendium\Ocd\Collection;

use InvalidArgumentException;

use Slendium\Ocd\Query\Ordering;

/**
 * Common functions for update and delete commands.
 *
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
trait CommonUpdateAndDeleteCommandUtils {

	/**
	 * Enforces a limit on the amount of documents affected, throwing if the command implementation
	 * does not support limits.
	 * @since 1.0
	 * @see LimitableCommand
	 * @template T of WriteCommand
	 * @param T $command
	 * @param int<1,max> $limit
	 * @return T&LimitableCommand
	 */
	public static function enforceLimit(WriteCommand $command, int $limit): WriteCommand {
		if (!($command instanceof LimitableCommand)) {
			throw new InvalidArgumentException('Expected given command to be limitable');
		}

		$command->limit = $limit; // @phpstan-ignore assign.propertyType (bug? limit is not a plain int??)
		return $command;
	}

	/**
	 * Suggests a limit for the amount of documents affected. Does nothing if the command implementation
	 * does not support limits.
	 * @since 1.0
	 * @see LimitableCommand
	 * @template T of WriteCommand
	 * @param T $command
	 * @param int<1,max> $limit
	 * @return T
	 */
	public static function suggestLimit(WriteCommand $command, int $limit): WriteCommand {
		if ($command instanceof LimitableCommand) {
			$command->limit = $limit; // @phpstan-ignore assign.propertyType (bug? limit is not a plain int??)
		}

		return $command;
	}

	/**
	 * Enforces a sort order to the command, throwing if the command does not support sorting.
	 * @since 1.0
	 * @see \Slendium\Ocd\Query\SortOrder
	 * @template T of WriteCommand
	 * @param T $command
	 * @param list<Ordering> $order
	 * @return T&SortableCommand
	 */
	public static function enforceOrder(WriteCommand $command, array $order): WriteCommand&SortableCommand {
		if (!($command instanceof SortableCommand)) {
			throw new InvalidArgumentException('Expected given command to be sortable');
		}

		$command->order = $order;
		return $command;
	}

	/** @codeCoverageIgnore */
	private function __construct() { }

}
