<?php declare(strict_types=1);

namespace STDW\Structure\Immutable;

use Traversable;
use ArrayIterator;
use UnitEnum;

use STDW\Contract\Structure\ImmutableInterface;
use STDW\Structure\Immutable\Exception\ImmutableException;
use STDW\Structure\Immutable\Exception\ImmutableAccessException;


class Immutable implements ImmutableInterface
{
    private const MAX_DEPTH = 256;

    /**
     * @var array<int|string, mixed>
     */
    protected readonly array $data;

    protected readonly string $type;


    /**
     * @param array<int|string, mixed> $array
     * @param int $depth Internal recursion guard.
     * @param string $path Internal path used in error messages.
     * @return void
     * @throws ImmutableException
     */
    final protected function __construct(array $array, int $depth = 0, string $path = 'root')
    {
        if ($depth > self::MAX_DEPTH) {
            throw new ImmutableException(
                'Maximum nesting depth of '. self::MAX_DEPTH ." exceeded at '{$path}'"
            );
        }

        $this->type = $this->classify($array);

        if ($this->isAssoc()) {
            /** @var array<string, mixed> $array */
            $this->validateProperties($array);
        }

        $this->data = $this->build($array, $depth, $path);
    }


    /**
     * @param array<int|string, mixed> $array
     * @return static
     * @throws ImmutableException
     */
    public static function fromArray(array $array): static
    {
        return new static($array);
    }


    /**
     * Whether the key exists, even when its value is null.
     *
     * @param int|string $key
     * @return bool
     */
    public function has(int|string $key): bool
    {
        return array_key_exists($key, $this->data);
    }

    /**
     * @return array<int|string, mixed>
     */
    public function toArray(): array
    {
        $plain = [];

        foreach ($this->data as $key => $value) {
            $plain[$key] = $value instanceof ImmutableInterface
                ? $value->toArray()
                : $value;
        }

        return $plain;
    }


    /** Serialization */

    /**
     * @return array<int|string, mixed>
     * @throws ImmutableAccessException
     */
    public function __serialize(): array
    {
        throw new ImmutableAccessException('Immutable instances cannot be serialized');
    }

    /**
     * @param array<int|string, mixed> $data
     * @return void
     * @throws ImmutableAccessException
     */
    public function __unserialize(array $data): void
    {
        throw new ImmutableAccessException('Immutable instances cannot be unserialized');
    }


    /** Object */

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
     * @return void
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
     * @return void
     * @throws ImmutableAccessException
     */
    public function __unset(int|string $key): void
    {
        throw new ImmutableAccessException("Cannot unset properties on immutable objects");
    }


    /** List */

    /**
     * @param mixed $offset
     * @return mixed
     * @throws ImmutableAccessException
     */
    public function offsetGet(mixed $offset): mixed
    {
        if ($this->isList()) {
            return is_int($offset) ? ($this->data[$offset] ?? null) : null;
        }

        throw new ImmutableAccessException("Index access is only allowed on lists");
    }

    /**
     * @param mixed $offset
     * @param mixed $value
     * @return void
     * @throws ImmutableAccessException
     */
    public function offsetSet(mixed $offset, mixed $value): void
    {
        throw new ImmutableAccessException("Cannot modify immutable object");
    }

    /**
     * @param mixed $offset
     * @return bool
     * @throws ImmutableAccessException
     */
    public function offsetExists(mixed $offset): bool
    {
        if ($this->isList()) {
            return is_int($offset) && isset($this->data[$offset]);
        }

        throw new ImmutableAccessException("Index access is only allowed on lists");
    }

    /**
     * @param mixed $offset
     * @return void
     * @throws ImmutableAccessException
     */
    public function offsetUnset(mixed $offset): void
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


    /** Helpers */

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
     * @throws ImmutableException
     */
    protected function classify(array $array): string
    {
        if (array_is_list($array)) {
            return 'list';
        }

        $hasInt = false;
        $hasString = false;

        foreach (array_keys($array) as $key) {
            is_int($key) ? ($hasInt = true) : ($hasString = true);

            if ($hasInt && $hasString) {
                throw new ImmutableException('Mixed arrays are not supported');
            }
        }

        if ($hasInt) {
            throw new ImmutableException(
                'Non-sequential integer keys are not supported; use array_values() to normalize a list'
            );
        }

        return 'assoc';
    }

    /**
     * @param array<string, mixed> $array
     * @return void
     * @throws ImmutableException
     */
    protected function validateProperties(array $array): void
    {
        foreach (array_keys($array) as $key) {
            if ( ! preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $key)) {
                throw new ImmutableException("Invalid property name '{$key}'");
            }
        }
    }

    /**
     * @param array<int|string, mixed> $array
     * @param int $depth
     * @param string $path
     * @return array<int|string, mixed>
     * @throws ImmutableException
     */
    protected function build(array $array, int $depth, string $path): array
    {
        $data = [];

        foreach ($array as $key => $item) {
            $childPath = $path .'.'. $key;

            if (is_array($item)) {
                $data[$key] = new static($item, $depth + 1, $childPath);
                continue;
            }

            if ($item instanceof UnitEnum) {
                $data[$key] = $item;
                continue;
            }

            if (is_object($item) || is_resource($item)) {
                throw new ImmutableException(
                    "Unsupported value at '{$childPath}': ". get_debug_type($item)
                );
            }

            $data[$key] = $item;
        }

        return $data;
    }
}
