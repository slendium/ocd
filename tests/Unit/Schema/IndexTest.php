<?php

namespace Slendium\OcdTests\Unit\Schema;

use SortDirection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Ocd\Schema\Index;
use Slendium\Ocd\Schema\IndexPart;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[CoversClass(Index::class)]
final class IndexTest extends TestCase {

	#[Test]
	public function __construct_shouldConvertListToNulledIndexParts(): void {
		$expectedResult = [ new IndexPart('foo', null) ];
		$list = [ 'foo' ];

		$result = new Index($list)->parts;

		$this->assertEquals($expectedResult, $result);
	}

	#[Test]
	public function __construct_shouldConvertMapToParts(): void {
		$expectedResult = [
			new IndexPart('asc', SortDirection::Ascending),
			new IndexPart('desc', SortDirection::Descending),
			new IndexPart('null', null)
		];
		$map = [
			'asc' => SortDirection::Ascending,
			'desc' => SortDirection::Descending,
			'null' => null
		];

		$result = new Index($map)->parts;

		$this->assertEquals($expectedResult, $result);
	}

}
