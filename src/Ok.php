<?php

declare(strict_types=1);

namespace StdLibrary\ResultType;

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

    /**
     * Returns true if the result is Ok.
     */
    public function isOk(): bool
    {
        return true;
    }
}
