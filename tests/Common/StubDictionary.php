<?php

namespace Slendium\OcdTests\Common;

use ArrayAccess;
use ArrayIterator;
use Countable;
use IteratorAggregate;
use LogicException;
use Override;
use Traversable;

/**
 * @internal
 * @implements ArrayAccess<string|int, mixed>
 * @implements IteratorAggregate<string|int, mixed>
 * @author C. Fahner
 * @copyright Slendium 2026
 */
class StubDictionary implements ArrayAccess, Countable, IteratorAggregate {

	/** @param array<mixed> $values */
	public function __construct(private array $values = [ ]) { }

	#[Override]
	public function offsetExists(mixed $offset): bool {
		return isset($this->values[$offset]);
	}

	#[Override]
	public function offsetGet(mixed $offset): mixed {
		return $this->values[$offset]
			?? throw new LogicException('Offset does not exist');
	}

	#[Override]
	public function offsetSet(mixed $offset, mixed $value): void {
		throw new LogicException('Immutable');
	}

	#[Override]
	public function offsetUnset(mixed $offset): void {
		throw new LogicException('Immutable');
	}

	#[Override]
	public function count(): int {
		return \count($this->values);
	}

	#[Override]
	public function getIterator(): Traversable {
		return new ArrayIterator($this->values);
	}

}
