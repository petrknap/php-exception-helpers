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
    // @todo protected const string VERB = 'process';

    /**
     * @param T $data
     * @param non-empty-string|null $operation failed operation, usually `__METHOD__`
     */
    public function __construct(
        private readonly mixed $data,
        ?string $operation = null,
        ?Throwable $previous = null,
    ) {
        $dataType = get_debug_type($data) . match (true) {
            is_string($data) => sprintf('(%d)', strlen($data)),
            is_array($data) => sprintf('(%d)', count($data)),
            default => '',
        };

        parent::__construct(
            message: $operation !== null
                ? sprintf('%s could not process %s', $operation, $dataType) // @todo use static::VERB
                : sprintf('Could not process %s', $dataType), // @todo use static::VERB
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
