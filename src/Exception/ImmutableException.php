<?php declare(strict_types=1);

    namespace STDW\Immutable\Exception;

    use Exception;
    use Throwable;


    class ImmutableException extends Exception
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
