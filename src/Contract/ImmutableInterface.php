<?php declare(strict_types=1);

    namespace STDW\Immutable\Contract;

    use ArrayAccess;
    use IteratorAggregate;

    use STDW\Immutable\Exception\ImmutableException;
    use STDW\Immutable\Exception\ImmutableAccessException;


    /**
     * @extends ArrayAccess<int|string, mixed>
     * @extends IteratorAggregate<int|string, mixed>
     */
    interface ImmutableInterface extends ArrayAccess, IteratorAggregate
    {
        /**
         * @param array<int|string, mixed> $array
         * @return ImmutableInterface<int|string, mixed>
         * @throws ImmutableException
         */
        public static function fromArray(array $array): ImmutableInterface;

        /**
         * @param int|string $key
         * @return mixed
         * @throws ImmutableAccessException
         */
        public function __get(int|string $key): mixed;

        /**
         * @param int|string $key
         * @param mixed $value
         * @return void
         * @throws ImmutableAccessException
         */
        public function __set(int|string $key, mixed $value): void;

        /**
         * @param int|string $key
         * @return bool
         */
        public function __isset(int|string $key): bool;

        /**
         * @param int|string $key
         * @return void
         * @throws ImmutableAccessException
         */
        public function __unset(int|string $key): void;

        /** @return array<int|string, mixed>
         */
        public function toArray(): array;
    }
