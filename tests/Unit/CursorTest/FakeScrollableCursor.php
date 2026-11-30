<?php

namespace Slendium\OcdTests\Unit\CursorTest;

use ArrayAccess;
use ArrayObject;
use Closure;
use Countable;
use IteratorAggregate;
use Override;
use Traversable;

use Slendium\Ocd\Cursor\Scrollable;

/**
 * @internal
 * @implements IteratorAggregate<ArrayAccess<non-empty-string,mixed>&Countable&Traversable<non-empty-string,mixed>>
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class FakeScrollableCursor implements IteratorAggregate, Scrollable {

	/** @param-closure-this self $iterationStartHandler */
	public function __construct(

		/** @var int<0,max> */
		#[Override]
		public int $skip,

		/** @var int<0,max> */
		#[Override]
		public int $limit,

		/** @var Closure():void */
		private Closure $iterationStartHandler = static function() { },

	) { }

	#[Override]
	public function getIterator(): Traversable {
		$this->iterationStartHandler->bindTo($this)();
		yield new ArrayObject([ 'id' => 1 ]); // @phpstan-ignore generator.valueType (bug?)
	}

}
