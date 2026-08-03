<?php declare(strict_types=1);

    namespace STDW\Immutable\Contract;

    use ArrayAccess;
    use IteratorAggregate;

    /**
     * @extends ArrayAccess<int|string, mixed>
     * @extends IteratorAggregate<int|string, mixed>
     */
    interface ImmutableInterface extends ArrayAccess, IteratorAggregate
	{
        /**
         * @param array<int|string, mixed> $array
         * @return ImmutableInterface<int|string, mixed>
         */
        public static function fromArray(array $array): ImmutableInterface;

        /**
         * @param int|string $key
         * @return mixed
         */
        public function __get(int|string $key): mixed;

        /**
         * @param int|string $key
         * @return bool
         */
        public function __isset(int|string $key): bool;

        /**
         * @return array<int|string, mixed>
         */
        public function toArray(): array;
    }
