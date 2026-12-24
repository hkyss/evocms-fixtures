<?php

declare(strict_types=1);

namespace hkyss\Fixtures\Tests\Unit;

use hkyss\Fixtures\Bench\Bench;
use hkyss\Fixtures\Console\Environment;
use hkyss\Fixtures\Generate\Generator;
use hkyss\Fixtures\Generate\Writer;
use hkyss\Fixtures\Panel\Config;
use hkyss\Fixtures\Panel\Endpoint;
use hkyss\Fixtures\Panel\ManagerGate;
use hkyss\Fixtures\Panel\Writes;
use hkyss\Fixtures\Record\Ledger;
use Illuminate\Database\Connection;
use PHPUnit\Framework\TestCase;

class PanelWritesTest extends TestCase
{
    /** @dataProvider refusedSites */
    public function testAProductionLookingSiteIsNotWrittenTo(string ...$addresses): void
    {
        $refusal = Writes::refusal(new Environment('production', false), array_values($addresses), false);

        $this->assertStringContainsString('FIXTURES_PANEL_WRITES', (string) $refusal);
    }

    /** @return array<string, list<string>> */
    public static function refusedSites(): array
    {
        return [
            'public address' => ['https://example.com/'],
            'nothing configured' => [],
            'one public name among local ones' => ['site.localhost', 'example.com'],
            'local word inside a public host' => ['https://localhost.example.com/'],
        ];
    }

    /** @dataProvider localAddresses */
    public function testASiteConfiguredWithALocalAddressIsWrittenTo(string $address): void
    {
        $this->assertNull(Writes::refusal(new Environment('production', false), [$address], false));
    }

    /** @return array<string, array{string}> */
    public static function localAddresses(): array
    {
        return [
            'stand url' => ['http://project.localhost/'],
            'hostname' => ['project.localhost'],
            'localhost' => ['http://localhost:8080/'],
            'loopback' => ['http://127.0.0.1/'],
            'test domain' => ['http://project.test/'],
        ];
    }

    public function testADevelopmentEnvironmentOrTheFlagAllowsWrites(): void
    {
        $this->assertNull(Writes::refusal(new Environment('local', false), ['https://example.com/'], false));
        $this->assertNull(Writes::refusal(new Environment('production', false), ['https://example.com/'], true));
    }

    public function testTheEndpointRefusesMakeAndDropButNotTheRest(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->expects($this->never())->method($this->anything());
        $ledger = new Ledger($connection);
        $endpoint = new Endpoint(
            $ledger,
            new Generator($connection, $ledger, new Writer($connection)),
            new Bench($connection),
            Config::fromValue('gated', static fn (): bool => true, 100, 'not here')
        );

        $this->assertSame(['ok' => false, 'why' => 'not here'], $endpoint->handle('make', ['documents' => '10']));
        $this->assertSame(['ok' => false, 'why' => 'not here'], $endpoint->handle('drop', []));
        $this->assertSame(['ok' => false, 'why' => 'unknown action'], $endpoint->handle('other', []));
    }

    public function testTheDefaultGateNeedsAManagerWhoMayChangeSettings(): void
    {
        $this->assertTrue(ManagerGate::allows($this->evolution(loggedIn: true, permissions: ['settings'])));
        $this->assertFalse(ManagerGate::allows($this->evolution(loggedIn: true, permissions: ['edit_document'])));
        $this->assertFalse(ManagerGate::allows($this->evolution(loggedIn: false, permissions: ['settings'])));
    }

    /** @param list<string> $permissions */
    private function evolution(bool $loggedIn, array $permissions): object
    {
        return new class ($loggedIn, $permissions) {
            /** @param list<string> $permissions */
            public function __construct(private readonly bool $loggedIn, private readonly array $permissions)
            {
            }

            public function isLoggedIn(string $context): bool
            {
                return $context === 'mgr' && $this->loggedIn;
            }

            public function hasPermission(string $permission, string $context): bool
            {
                return $context === 'mgr' && in_array($permission, $this->permissions, true);
            }
        };
    }
}
