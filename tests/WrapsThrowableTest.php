<?php

declare(strict_types=1);

namespace PetrKnap\ExceptionHelpers;

use Error;
use Exception;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Throwable;

final class WrapsThrowableTest extends TestCase
{
    #[DataProvider('dataProvider')]
    public function testAttachesPrevious(Throwable $throwable): void
    {
        self::assertSame(
            $throwable,
            (new class ($throwable) extends Exception {
                use WrapsThrowable;
            })->getPrevious(),
        );
    }

    #[DataProvider('dataProvider')]
    public function testForwardsMessage(Throwable $throwable, string $expectedMessage): void
    {
        self::assertSame(
            $expectedMessage,
            (new class ($throwable) extends Exception {
                use WrapsThrowable;
            })->getMessage(),
        );
    }

    public static function dataProvider(): array
    {
        return [
            Error::class => [new Error('error message'), 'error message'],
            Exception::class => [new Exception('exception message'), 'exception message'],
        ];
    }
}
