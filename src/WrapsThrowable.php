<?php

declare(strict_types=1);

namespace PetrKnap\ExceptionHelpers;

use Exception;
use Throwable;

/**
 * @require-extends Exception
 */
trait WrapsThrowable
{
    public function __construct(
        Throwable $throwable,
    ) {
        parent::__construct(
            message: $throwable->getMessage(),
            previous: $throwable,
        );
    }
}
