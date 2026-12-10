<?php

declare(strict_types=1);

namespace PetrKnap\ExceptionHelpers;

use Exception;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;

final class WrapsDataTest extends TestCase
{
    #[DataProvider('contains')]
    public function testContainsData(mixed $data): void
    {
        self::assertSame(
            $data,
            (new class ($data) extends Exception {
                use WrapsData;
            })->getData(),
        );
    }

    #[DataProvider('contains')]
    public function testContainsMessage(mixed $data, ?string $reason, string $expectedMessage): void
    {
        $exception = $reason === null ? new class ($data) extends Exception {
            use WrapsData;
        } : new class ($data, reason: $reason) extends Exception {
            use WrapsData;
        };

        self::assertSame($expectedMessage, $exception->getMessage());
    }

    public function testContainsPrevious(): void
    {
        $previous = new Exception();

        self::assertSame(
            $previous,
            (new class (null, previous: $previous) extends Exception {
                use WrapsData;
            })->getPrevious(),
        );
    }

    public static function contains(): array
    {
        return [
            'null' => [null, null, 'Could not process null'],
            'null + plain reason' => [null, 'Unsupported input', 'Unsupported input'],
            'null + formatted reason' => [null, 'Unsupported input: %s', 'Unsupported input: null'],
            'array - empty' => [[], null, 'Could not process array(0)'],
            'array - non-empty' => [[null, null, null], null, 'Could not process array(3)'],
            'boolean' => [false, null, 'Could not process bool'],
            'integer' => [0, null, 'Could not process int'],
            'string - empty' => ['', null, 'Could not process string(0)'],
            'string - non-empty' => ['string', null, 'Could not process string(6)'],
            'object' => [new stdClass(), null, 'Could not process stdClass'],
        ];
    }
}
