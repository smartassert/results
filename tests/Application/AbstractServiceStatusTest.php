<?php

declare(strict_types=1);

namespace App\Tests\Application;

use PHPUnit\Framework\Assert;

abstract class AbstractServiceStatusTest extends AbstractApplicationTest
{
    public function testGetStatus(): void
    {
        $response = $this->applicationClient->makeServiceStatusRequest();

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('application/json', $response->getHeaderLine('content-type'));

        $responseData = json_decode($response->getBody()->getContents(), true);
        self::assertIsArray($responseData);

        Assert::assertSame(
            [
                'identifier' => 'results',
                'status' => [
                    'ready' => $this->getExpectedReadyValue(),
                ],
            ],
            $responseData,
        );
    }

    abstract protected function getExpectedReadyValue(): bool;
}
