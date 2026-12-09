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
    public function testContainsMessage(mixed $data, string $expectedMessage): void
    {
        self::assertSame(
            $expectedMessage,
            (new class ($data) extends Exception {
                use WrapsData;
            })->getMessage(),
        );
    }

    public static function contains(): array
    {
        return [
            'NULL' => [null, 'Could not process NULL'],
            'boolean' => [false, 'Could not process boolean'],
            'integer' => [0, 'Could not process integer'],
            'empty string' => ['', 'Could not process string(0)'],
            'non-empty string' => ['string', 'Could not process string(6)'],
            'object' => [new stdClass(), 'Could not process stdClass'],
        ];
    }
}
