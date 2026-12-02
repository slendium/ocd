<?php

namespace Slendium\Ocd\Schema;

use Attribute;
use SortDirection;

/**
 * A plain index without any constraints.
 *
 * See {@see Constraint\Unique} to create unique fields.
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
final readonly class Index {

	/**
	 * @since 1.0
	 * @var non-empty-list<IndexPart>
	 */
	public array $parts;

	/**
	 * @since 1.0
	 * @param non-empty-array<non-empty-string,?SortDirection>|non-empty-list<non-empty-string> $fields
	 */
	public function __construct(array $fields) {
		$indexParts = [ ];
		foreach ($fields as $key => $fieldOrDirection) {
			if (\is_string($fieldOrDirection)) {
				$indexParts[] = new IndexPart($fieldOrDirection, null);
			} else { // instanceof ?SortDirection
				$indexParts[] = new IndexPart((string)$key, $fieldOrDirection);
			}
		}
		$this->parts = $indexParts;
	}

}
