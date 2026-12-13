# The object-collection-documentor

Database- and framework agnostic database abstraction layer / ORM for PHP.

* Supports MongoDB and SQL-based databases, can be extended further
* Entities are based on plain PHP classes, adding `#[Attribute]`'s only where more specificity is needed
* Does not force the active record pattern, inheritance, or a rich domain model (nor exclude them)
* Automatable schema upgrades and data conversions
* Supports custom types
* No LLM-generated code
* No dependencies

## Installation

Requires **PHP >= 8.6**.
Run `composer require slendium/ocd` to add it to your project.
To use the ORM you also need to add one of the database-specific implementations:

* [MariaDB](https://git.frisiapp.com/slendium/ocd-mariadb)
* [SQLite](https://git.frisiapp.com/slendium/ocd-sqlite)
* [MongoDB](https://git.frisiapp.com/slendium/ocd-mongodb)
* [In-memory](https://git.frisiapp.com/slendium/ocd-memory) (for testing)

For implementors there is also the [OCD tests](https://git.frisiapp.com/slendium/ocd-conformance-tests) package,
which contains implementation guides and PHPUnit tests.

## Terminology

Different databases use different terms to describe the same concepts.
For this library they have been normalized as follows:

* **Document**: the main data holder, also commonly called a *record* or *row* in SQL databases.
* **Collection**: contains *documents* that can be queried, manipulated and deleted.
  Optionally enforces a *schema* or *constraints* and supports indexing.
* **Field**: a named key associated with a value in a *document*, usually called a *column* in SQL databases.
* **Structured field**: a field containing structured data such as objects or arrays, commonly implemented
  as a JSON column in SQL databases.
* **Constraint**: a restriction applied to each *document* in a *collection*, such as the uniqueness of a field.

## Examples

### Data definition

An entity can be declared just like any PHP class, adding `#[Attribute]`'s where needed.

```php
final readonly class Product implements Entity {

	public function __construct(

		#[Override]
		public Entity\UniqueIdentifier $id,

		#[Schema\Field\Indexed]
		public DateTimeImmutable $createdAt,

		public string $name,

		// Declare an explicit type when the defaults are not a good fit
		#[Schema\Types\String_(characterLimit: 12), Schema\Constraint\Unique]
		public string $sku,

		public float $price,

		// Declares semi-structured data on the entity (nested documents in MongoDB, JSON in SQL)
		public array $details,

		// Automatically create references to other entities (aka. foreign keys)
		public Category $category,

		// ... or integrate custom objects with their own (de)serialization logic
		public CustomState $state,

		// Backed enums automatically become part of the schema
		public Condition $condition = Condition::New,

		public bool $isVisible = false,

		public int $stock = 0,

	) { }

}
```

### Querying

Data can be queried using a set of generalized expressions.
You can manually construct them, use a predefined builder utility or create your own builder.
An example using the built-in "document shape" query builder:

```php
use Slendium\Ocd\Query\DocumentShape as Q;

$filter = Q::create([
	'year' => 2026, // match a literal int
	'views' => Q::gte(1000),
	'title' => Q::regex('^'),
	'tags' => Q::matchSome([ 'news', 'updates' ])
]);

$cursor = $collection->openCursor()
	|> Cursor::filter(?, $filter)
	|> Cursor::scroll(?, $page * PAGE_SIZE, PAGE_SIZE);

foreach ($cursor as $doc) { } // do something with each document
```

### Manipulating data

#### Inserting data

Data can be inserted by passing "documents" to an insert command.
A document is any object that is `ArrayAccess&Countable&Traversable` with non-empty strings for keys.
See the documentation of the `Collection::startInsert()` function to learn more about what types of
values can be contained in inserted documents.
An example:

```php
$document = new MutableDocument([
	'name' => 'foo',
	'createdAt' => new DateTime,
	'location' => [ $latitude, $longitude ],
	'owner' => $userEntity,
]);

$collection->startInsert([ $document ])
	|> InsertCommand::fireAndForget(?);
```

#### Updating data

Data can be updated by providing a query and a list of update statements.
Analogous to the query example, update lists can be constructed manually or through builder utilities.
An example:

```php
use Slendium\Ocd\Query\DocumentShape as Q;
use Slendium\Ocd\Query\DocumentUpdate as U;

$updates = U::create([
	'name' => $newName,
	'modificationCount' => U::add(1),
	'auditLog' => U::append("At $modifiedAt, user {$user->name} changed name to `$newName`"),
	'details' => U::path([ 'cleanFlag', U::reset() ])
]);

$collection->startUpdate(Q::createForId($id), $updates)
	|> UpdateCommand::execute(?);
```

#### Deleting data

Data can be deleted by creating a delete command and executing it.
An example:

```php
$collection->startDelete(Q::createForId($id))
	|> DeleteCommand::enforceLimit(?, 1)
	|> DeleteCommand::execute(?);
```

## Roadmap

1. **[Done]** Describing the schema
1. **[Done]** Data manipulation (create, update, delete)
1. **[Done]** Reading queried data from a cursor
1. **[Done]** Relationships and indices
1. **[Done]** Entity reassembly
1. Geospatial data
1. Subquery support
1. Data aggregation
1. Transactions

### Out of scope

Tracking entity changes, persisting entities, and the active record pattern.

