<?php

declare(strict_types=1);

namespace PetrKnap\ExceptionHelpers;

use LogicException;

final class NotImplemented
{
    private function __construct()
    {
    }

    /**
     * @throws LogicException
     */
    public static function throw(?string $something = null): never
    {
        throw new LogicException(
            message: ($something ?? 'This') . ' is not implemented',
        );
    }
}
