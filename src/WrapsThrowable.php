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
    /**
     * @param non-empty-string $reason `sprintf` template with up to one `%s` placeholder (replaced with `$throwable->getMessage()`)
     */
    public function __construct(
        Throwable $throwable,
        string $reason = '%s',
    ) {
        parent::__construct(
            message: sprintf($reason, $throwable->getMessage()),
            previous: $throwable,
        );
    }
}
