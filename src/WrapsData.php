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
     * @param T $data data to wrap; avoid passing secrets or sensitive values (such as tokens or credentials) that could leak via logs or error handlers
     * @param non-empty-string $reason `sprintf` template with up to one `%s` placeholder (replaced with data type)
     */
    public function __construct(
        private readonly mixed $data,
        string $reason = 'Could not process %s',
        ?Throwable $previous = null,
    ) {
        $dataType = get_debug_type($data) . match (true) {
            is_string($data) => sprintf('(%d)', strlen($data)),
            is_array($data) => sprintf('(%d)', count($data)),
            default => '',
        };

        parent::__construct(
            message: sprintf($reason, $dataType),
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
