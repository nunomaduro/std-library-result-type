# AGENTS.md - Coding Agent Guidelines

This document provides guidelines for AI coding agents working on the `result-type` library,
a PHP implementation of the Result type pattern for explicit error handling.

## Project Overview

- **Namespace**: `StdLibrary\ResultType`
- **PHP Version**: 8.4+
- **Testing**: Pest PHP
- **Static Analysis**: PHPStan (level max)
- **Code Style**: Laravel Pint
- **Refactoring**: Rector

## Build/Lint/Test Commands

### Running Tests

```bash
# Run all tests
./vendor/bin/pest

# Run a single test file
./vendor/bin/pest tests/Feature.php

# Run a single test by name (partial match)
./vendor/bin/pest --filter="returns true for Ok"

# Run tests with coverage (requires Xdebug/PCOV)
composer test:unit
```

### Code Quality

```bash
# Fix code style (Pint)
composer lint

# Check code style without fixing
composer test:lint

# Run static analysis (PHPStan)
composer test:types

# Run Rector refactors
composer refactor

# Check Rector without applying
composer test:refactor

# Run type coverage check
composer test:type-coverage

# Check for typos (Peck)
composer test:typos

# Run ALL checks
composer test
```

## Code Style Guidelines

### File Structure

Every PHP file must start with:

```php
<?php

declare(strict_types=1);

namespace StdLibrary\ResultType;
```

### Imports

- Use statements go after the namespace declaration
- One blank line before and after the use block
- Imports are sorted alphabetically by Pint
- Group by: classes, functions, constants (if applicable)

### Classes

- Use `final` by default unless inheritance is explicitly needed
- Use `readonly` for immutable classes (preferred for Result types)
- One class per file
- Class name matches filename
- Always use constructor property promotion

### Type Declarations

- Always use native type hints for parameters and return types
- Use union types when necessary: `string|int`
- Use `mixed` sparingly, prefer specific types
- Never use `@return void` in PHPDoc if method has `: void` return type

### PHPDoc & Generics

- Use `@template` for generic type parameters
- Prefix templates with `T`: `TValue`, `TError`, `TNewValue`
- Document `@implements` for interface generic bindings
- Use `never` for impossible type positions

```php
/**
 * @template TValue
 *
 * @implements Result<TValue, never>
 */
final readonly class Ok implements Result
{
    /**
     * @param  TValue  $value
     */
    public function __construct(
        private mixed $value,
    ) {}
}
```

### Naming Conventions

| Type | Convention | Example |
|------|-----------|---------|
| Classes | PascalCase | `Ok`, `Err`, `Result` |
| Interfaces | PascalCase | `Result` |
| Methods | camelCase | `isOk`, `unwrapOr`, `andThen` |
| Properties | camelCase | `$value`, `$error` |
| Templates | TPascalCase | `TValue`, `TError` |
| Constants | SCREAMING_SNAKE | `MAX_RETRIES` |

### Formatting Rules

- 4 spaces for indentation (no tabs)
- Opening braces on same line for classes and methods
- Single blank line between methods
- Trailing commas in multi-line arrays and parameter lists

## Testing Guidelines

Tests live in `tests/` directory with `Tests\` namespace:

```php
<?php

use StdLibrary\ResultType\Err;
use StdLibrary\ResultType\Ok;

it('returns true for Ok::isOk()', function (): void {
    $result = new Ok('value');

    expect($result->isOk())->toBeTrue();
});
```

### Test Naming

- Use `it('does something specific', ...)` format
- Be descriptive about the behavior being tested
- Include class/method name when relevant: `'returns true for Ok::isOk()'`

### Coverage Requirements

- 100% code coverage is enforced
- 100% type coverage is enforced
- All public methods must have tests

## Static Analysis (PHPStan)

- Level: `max` (strictest)
- All code in `src/` is analyzed
- No baseline - all issues must be resolved
- Generic types must be properly annotated

## Rector Rules

Rector enforces:
- Dead code removal
- Code quality improvements
- Type declaration additions
- Privatization where possible
- Early returns
- Strict boolean comparisons
- PHP 8.4 compatibility

## Architecture Notes

### Result Pattern

The Result type represents either success (`Ok`) or failure (`Err`):

- `Ok<TValue>` - Contains a success value
- `Err<TError>` - Contains an error value
- `Result<TValue, TError>` - Interface both implement

### Design Principles

1. **Immutability**: All Result instances are readonly
2. **Type Safety**: Full generic type support via PHPDoc
3. **Explicit Errors**: No exceptions for expected failures
4. **Chainable**: Methods return new Result instances
