<?php

declare(strict_types=1);

namespace StdLibrary\ResultType;

/**
 * @template TValue
 * @template TError
 */
interface Result
{
    /**
     * Returns true if the result is Ok.
     */
    public function isOk(): bool;
}
