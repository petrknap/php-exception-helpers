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

    #[DataProvider('dataGeneratesMessage')]
    public function testGeneratesMessage(Throwable $throwable, ?string $reason, string $expectedMessage): void
    {
        $exception = $reason === null ? new class ($throwable) extends Exception {
            use WrapsThrowable;
        } : new class ($throwable, reason: $reason) extends Exception {
            use WrapsThrowable;
        };

        self::assertSame($expectedMessage, $exception->getMessage());
    }

    public static function dataGeneratesMessage(): iterable
    {
        foreach (self::dataProvider() as $case => $args) {
            yield "{$case} + default reason" => [$args[0], null, $args[0]->getMessage()];
            yield "{$case} + plain reason" => [$args[0], 'Failure detected', 'Failure detected'];
            yield "{$case} + formatted reason" => [$args[0], 'Failure detected - %s', 'Failure detected - ' . $args[0]->getMessage()];
        }
    }

    public static function dataProvider(): array
    {
        return [
            Error::class => [new Error('message')],
            Exception::class => [new Exception('message')],
        ];
    }
}
