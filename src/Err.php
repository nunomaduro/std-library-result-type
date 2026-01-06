<?php

declare(strict_types=1);

namespace StdLibrary\ResultType;

/**
 * @template TError
 *
 * @implements Result<never, TError>
 */
final readonly class Err implements Result
{
    /**
     * @param  TError  $error
     */
    public function __construct(
        private mixed $error,
    ) {}

    /**
     * Returns true if the result is Ok.
     */
    public function isOk(): bool
    {
        return false;
    }
}
