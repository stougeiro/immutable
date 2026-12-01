<?php declare(strict_types=1);

use STDW\Immutable\Contract\ImmutableInterface;
use STDW\Immutable\Exception\ImmutableException;
use STDW\Immutable\Immutable;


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
