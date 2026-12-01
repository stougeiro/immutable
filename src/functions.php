<?php declare(strict_types=1);

use STDW\Contract\Structure\ImmutableInterface;
use STDW\Structure\Immutable\Exception\ImmutableException;
use STDW\Structure\Immutable\Immutable;


if ( ! function_exists('immutable')) {
    /**
     * Creates an immutable instance from an array.
     *
     * @param array<int|string, mixed> $array
     * @return ImmutableInterface
     * @throws ImmutableException
     */
    function immutable(array $array): ImmutableInterface
    {
        return Immutable::fromArray($array);
    }
}
