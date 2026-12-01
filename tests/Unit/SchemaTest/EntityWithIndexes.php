<?php

namespace Slendium\OcdTests\Unit\SchemaTest;

use Override;
use SortDirection;

use Slendium\Ocd\Entity;
use Slendium\Ocd\Schema;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Schema\Index([ 'fieldB', 'fieldC' ]), Schema\Index([ 'fieldD' => SortDirection::Ascending ])]
final readonly class EntityWithIndexes implements Entity {

	/** @return non-empty-list<Schema\Index> */
	public static function getExpectedIndexes(): array {
		return [
			new Schema\Index([ 'fieldA' ]),
			new Schema\Index([ 'fieldB', 'fieldC' ]),
			new Schema\Index([ 'fieldD' => SortDirection::Ascending ]),
			new Schema\Index([ 'fieldE' => SortDirection::Descending ])
		];
	}

	public function __construct(

		#[Override]
		public Entity\UniqueIdentifier $id,

		#[Schema\Field\Indexed]
		public string $fieldA,

		public string $fieldB,

		public string $fieldC,

		public string $fieldD,

		#[Schema\Field\Indexed(SortDirection::Descending)]
		public string $fieldE,

	) { }

}
