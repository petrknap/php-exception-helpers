<?php

declare(strict_types=1);

namespace PetrKnap\ExceptionHelpers;

use Exception;
use Throwable;

/**
 * @template T of mixed
 *
 * @require-extends Exception
 */
trait WrapsData
{
    /**
     * @param T $data
     */
    public function __construct(
        private readonly mixed $data,
        ?Throwable $previous = null,
    ) {
        parent::__construct(
            message: sprintf(
                'Could not process %s',
                is_string($data) ? sprintf('string(%d)', strlen($data)) : (is_object($data) ? get_class($data) : gettype($data)),
            ),
            previous: $previous,
        );
    }

    /**
     * @return T
     */
    public function getData(): mixed
    {
        return $this->data;
    }
}
