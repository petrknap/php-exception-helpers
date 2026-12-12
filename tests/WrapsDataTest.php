<?php

declare(strict_types=1);

namespace PetrKnap\ExceptionHelpers;

use Exception;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;

final class WrapsDataTest extends TestCase
{
    #[DataProvider('dataProvider')]
    public function testAttachesData(mixed $data): void
    {
        self::assertSame(
            $data,
            (new class ($data) extends Exception {
                use WrapsData;
            })->getData(),
        );
    }

    public function testAttachesPrevious(): void
    {
        $previous = new Exception();

        self::assertSame(
            $previous,
            (new class (null, previous: $previous) extends Exception {
                use WrapsData;
            })->getPrevious(),
        );
    }

    #[DataProvider('dataGeneratesMessage')]
    public function testGeneratesMessage(mixed $data, ?string $reason, string $expectedMessage): void
    {
        $exception = $reason === null ? new class ($data) extends Exception {
            use WrapsData;
        } : new class ($data, reason: $reason) extends Exception {
            use WrapsData;
        };

        self::assertSame($expectedMessage, $exception->getMessage());
    }

    public static function dataGeneratesMessage(): iterable
    {
        foreach (self::dataProvider() as $case => $args) {
            yield "{$case} + default reason" => [$args[0], null, "Could not process {$case}"];
            yield "{$case} + plain reason" => [$args[0], 'Unsupported data', 'Unsupported data'];
            yield "{$case} + formatted reason" => [$args[0], 'Unsupported data %s', "Unsupported data {$case}"];
        }
    }

    public static function dataProvider(): array
    {
        return [
            'null' => [null],
            'array(0)' => [[]],
            'array(3)' => [[null, null, null]],
            'bool' => [false],
            'int' => [0],
            'string(0)' => [''],
            'string(6)' => ['string'],
            'stdClass' => [new stdClass()],
        ];
    }
}
