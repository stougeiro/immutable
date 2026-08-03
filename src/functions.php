<?php declare(strict_types=1);

    use STDW\Immutable\Contract\ImmutableInterface;
    use STDW\Immutable\Immutable;


    /**
     * Creates an immutable instance from an array.
     * 
     * @param array<int|string, mixed> $array
     * @return ImmutableInterface<int|string, mixed>
     */
    function immutable(array $array): ImmutableInterface
    {
        return Immutable::fromArray($array);
    }
