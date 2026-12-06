<?php

namespace Slendium\OcdTests\Unit\Schema\FieldTest;

use Override;

use Slendium\Ocd\Entity;
use Slendium\Ocd\Schema\Types as SchemaTypes;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final readonly class BuiltinTypesAsAttributesEntity implements Entity {

	public function __construct(

		#[Override]
		public Entity\UniqueIdentifier $id,

		#[SchemaTypes\DateTime]
		public mixed $dateTime,

		#[SchemaTypes\DateTimeMutable]
		public mixed $dateTimeMutable,

		#[SchemaTypes\Binary]
		public mixed $binary,

		#[SchemaTypes\Enumeration(FakeBackedEnum::class)]
		public mixed $enum,

		#[SchemaTypes\Map]
		public mixed $map,

		#[SchemaTypes\String_]
		public mixed $string,

		#[SchemaTypes\Float32]
		public mixed $float32,

		#[SchemaTypes\Float64]
		public mixed $float64,

		#[SchemaTypes\Int8]
		public mixed $int8,

		#[SchemaTypes\Int16]
		public mixed $int16,

		#[SchemaTypes\Int32]
		public mixed $int32,

		#[SchemaTypes\Int64]
		public mixed $int64,

		#[SchemaTypes\UInt8]
		public mixed $uint8,

		#[SchemaTypes\UInt16]
		public mixed $uint16,

		#[SchemaTypes\UInt32]
		public mixed $uint32,

		#[SchemaTypes\Bool_]
		public mixed $bool,

	) { }

}
