<?php declare(strict_types=1);

    namespace STDW\Immutable;

    use Traversable;
    use ArrayIterator;

    use STDW\Immutable\Contract\ImmutableInterface;
    use STDW\Immutable\Exception\ImmutableException;
    use STDW\Immutable\Exception\ImmutableAccessException;


    class Immutable implements ImmutableInterface
    {
        /** @var array<int|string, mixed>
         */
        protected array $raw;

        /** @var array<int|string, mixed>
         */
        protected array $data;

        /** @var string
         */
        protected string $type;


        /**
         * @param array<int|string, mixed> $array
         * @return void 
         * @throws ImmutableException 
         */
        public function __construct(array $array)
        {
            $this->type = $this->classify($array);

            if ($this->isList()) {
                /** @property array<int, mixed> $raw
                 */
                $this->raw = array_values($array);
            } else if ($this->isAssoc()) {
                /** @property array<string, mixed> $raw
                 */
                $this->raw = $array;

                /** @var array<int, string> $keys
                 */
                $keys = array_keys($this->raw);

                foreach ($keys as $key) {
                    if ( ! preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $key)) {
                        throw new ImmutableException("Invalid property name '$key'");
                    }
                }
            } else {
                throw new ImmutableException("Mixed arrays are not supported");
            }

            /** @property array<int|string, mixed> $raw
             */
            foreach ($this->raw as $key => $item) {
                if (is_array($item)) {
                    $this->data[$key] = self::fromArray($item);
                } else {
                    $this->data[$key] = $item;
                } 
            }
        }


        /**
         * @param array<int|string, mixed> $array
         * @return ImmutableInterface 
         */
        public static function fromArray(array $array): ImmutableInterface
        {
            return new self($array);
        }

        /**
         * @return array<int|string, mixed>
         */
        public function toArray(): array
        {
            return $this->raw;
        }


        /** Object
         */

        /**
         * @param int|string $key 
         * @return mixed 
         * @throws ImmutableAccessException 
         */
        public function __get(int|string $key): mixed
        {
            if ($this->isAssoc()) {
                return $this->data[$key] ?? null;
            }

            throw new ImmutableAccessException("Property access is only allowed on objects");
        }

        /**
         * @param int|string $key 
         * @param mixed $value 
         * @throws ImmutableAccessException 
         */
        public function __set(int|string $key, mixed $value): void
        {
            throw new ImmutableAccessException("Cannot modify immutable object");
        }

        /**
         * @param int|string $key 
         * @return bool 
         */
        public function __isset(int|string $key): bool
        {
            return isset($this->data[$key]);
        }

        /**
         * @param int|string $key 
         * @throws ImmutableAccessException 
         */
        public function __unset(int|string $key): void
        {
            throw new ImmutableAccessException("Cannot unset properties on immutable objects");
        }


        /** List
         */

        /**
         * @param int|string $offset 
         * @return mixed 
         * @throws ImmutableAccessException 
         */
        public function offsetGet($offset): mixed
        {
            if ($this->isList()) {
                return $this->data[$offset] ?? null;
            }

            throw new ImmutableAccessException("Index access is only allowed on lists");
        }

        /**
         * @param int|string $offset 
         * @param mixed $value 
         * @return void 
         * @throws ImmutableAccessException 
         */
        public function offsetSet($offset, $value): void
        {
            throw new ImmutableAccessException("Cannot modify immutable object");
        }

        /**
         * @param int|string $offset 
         * @return bool 
         * @throws ImmutableAccessException 
         */
        public function offsetExists($offset): bool
        {
            if ($this->isList()) {
                return isset($this->data[$offset]);
            }

            throw new ImmutableAccessException("Index access is only allowed on lists");
        }

        /**
         * @param int|string $offset 
         * @return void 
         * @throws ImmutableAccessException 
         */
        public function offsetUnset($offset): void
        {
            throw new ImmutableAccessException("Cannot modify immutable object");
        }

        /**
         * @return Traversable<int|string, mixed> 
         * @throws ImmutableAccessException 
         */
        public function getIterator(): Traversable
        {
            if ($this->isList()) {
                return new ArrayIterator($this->data);
            }

            throw new ImmutableAccessException("Iteration is only allowed on lists");
        }


        /** Helpers
         */

        /**
         * @return bool 
         */
        protected function isList(): bool
        {
            return $this->type === 'list';
        }

        /**
         * @return bool 
         */
        protected function isAssoc(): bool
        {
            return $this->type === 'assoc';
        }

        /**
         * @param array<int|string, mixed> $array
         * @return string 
         */
        protected function classify(array $array): string
        {
            $hasInt = false;
            $hasString = false;

            /** @var array<int, int|string> $keys
             */
            $keys = array_keys($array);

            foreach ($keys as $key) {
                is_int($key) ? ($hasInt = true) : ($hasString = true);

                if ($hasInt && $hasString) {
                    return 'mixed';
                }
            }

            return ( ! $hasString || $hasInt) ? 'list' : 'assoc';
        }
    }
