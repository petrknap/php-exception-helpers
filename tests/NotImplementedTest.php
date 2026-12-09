<?php

declare(strict_types=1);

namespace PetrKnap\ExceptionHelpers;

use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class NotImplementedTest extends TestCase
{
    #[DataProvider('throws')]
    public function testThrows(?string $something, string $expectedMessage): void
    {
        self::expectException(LogicException::class);
        self::expectExceptionMessage($expectedMessage);

        NotImplemented::throw($something);
    }

    public static function throws(): array
    {
        return [
            'NULL' => [null, 'This is not implemented'],
            'method' => ['Method', 'Method is not implemented'],
        ];
    }
}
