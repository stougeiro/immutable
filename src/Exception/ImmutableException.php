<?php declare(strict_types=1);

namespace STDW\Structure\Immutable\Exception;

use RuntimeException;
use Throwable;
use STDW\Contract\Structure\StructureExceptionInterface;


class ImmutableException extends RuntimeException implements StructureExceptionInterface
{
    /**
     * @param string $message
     * @param null|Throwable $previous
     * @return void
     */
    public function __construct(string $message, ?Throwable $previous = null)
    {
        parent::__construct($message, previous: $previous);
    }
}
