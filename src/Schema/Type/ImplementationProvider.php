<?php

namespace Slendium\Ocd\Schema\Type;

use Attribute;
use Closure;

use Slendium\Ocd\Common\MarkerAttribute;
use Slendium\Ocd\Schema\Type;

/**
 * Associates a PHP class with a schema type.
 *
 * This allows the associated PHP class to be used as a type declaration on an entity field without
 * having to explicitly specify a schema type, separating behavior from database conversion code.
 *
 * ## Example
 *
 * Consider a class `GameState` and an associated schema type implementation `GameStateType`:
 *
 * ```php
 * class GameStateType implements Type { /* implementation *\/ }
 *
 * #[Schema\Type\ImplementationProvider(static function() { return GameStateType::instance(); })]
 * class GameState { /* implementation *\/ }
 * ```
 *
 * The `GameState` class will now be recognized as a type of its own, instead of another entity.
 * It can be used directly as the declared type of a field, for example in the following `Game` class.
 *
 * ```php
 * final readonly class Game implements Entity {
 *
 * 	public function __construct(
 *
 * 		#[Override]
 * 		public Entity\UniqueIdentifier $id,
 *
 * 		public GameState $state,
 *
 * 		// ...other fields
 *
 * 	) { }
 *
 * }
 * ```
 *
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2026
 */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class ImplementationProvider {

	use MarkerAttribute;

	/** @since 1.0 */
	public Type $implementation;

	/**
	 * @since 1.0
	 * @param (Closure():Type)|Type $provider
	 */
	public function __construct(Closure|Type $provider) {
		$this->implementation = $provider instanceof Closure
			? $provider()
			: $provider;
	}

}
