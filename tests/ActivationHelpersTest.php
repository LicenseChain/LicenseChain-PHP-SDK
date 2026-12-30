<?php

declare(strict_types=1);

namespace LicenseChain\Tests;

use LicenseChain\ApiClient;
use LicenseChain\Services\LicenseService;
use PHPUnit\Framework\TestCase;

final class ActivationHelpersTest extends TestCase
{
    public function testActivateAndDeactivatePostDocumentedBodies(): void
    {
        $calls = [];
        $client = $this->createMock(ApiClient::class);
        $client->method('post')->willReturnCallback(function (string $endpoint, array $data) use (&$calls): array {
            $calls[] = ['path' => $endpoint, 'body' => $data];
            return ['ok' => true];
        });
        $service = new LicenseService($client);

        $service->activate('KEY-1', ' device-1 ', ' Laptop ');
        $service->activate('KEY-1');
        $service->deactivate('KEY-1', 'lca_token', 'device-1');
        $service->deactivate('KEY-1', 'lca_token');

        $this->assertSame(['path' => '/licenses/activate', 'body' => ['key' => 'KEY-1', 'hwuid' => 'device-1', 'label' => 'Laptop']], $calls[0]);
        $this->assertSame('/licenses/activate', $calls[1]['path']);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', (string)$calls[1]['body']['hwuid']);
        $this->assertSame(['path' => '/licenses/deactivate', 'body' => ['key' => 'KEY-1', 'activationToken' => 'lca_token', 'hwuid' => 'device-1']], $calls[2]);
        $this->assertSame(['path' => '/licenses/deactivate', 'body' => ['key' => 'KEY-1', 'activationToken' => 'lca_token']], $calls[3]);

        $this->expectException(\LicenseChain\Exceptions\ValidationException::class);
        $service->deactivate('KEY-1', ' ');
    }
}
