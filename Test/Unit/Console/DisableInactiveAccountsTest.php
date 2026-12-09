<?php

declare(strict_types=1);
namespace Aligent\Pci4Compatibility\Test\Unit\Console;

use Aligent\Pci4Compatibility\Console\DisableInactiveAccounts;
use Aligent\Pci4Compatibility\Model\DisableInactiveAdminAccounts;
use Magento\Framework\Console\Cli;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;

/**
 * @see https://github.com/aligent/magento2-pci-4-compatibility/issues/25
 */
class DisableInactiveAccountsTest extends TestCase
{
    /**
     * Ensure an error from the deactivation is reported and the command exits with a failure code
     *
     * @return void
     */
    public function testCommandReportsErrors(): void
    {
        $disableInactiveAdminAccounts = $this->createMock(DisableInactiveAdminAccounts::class);
        $disableInactiveAdminAccounts->method('execute')
            ->willThrowException(new \RuntimeException('Database unavailable'));

        $commandTester = new CommandTester(new DisableInactiveAccounts($disableInactiveAdminAccounts));

        $exitCode = $commandTester->execute([]);

        $this->assertSame(Cli::RETURN_FAILURE, $exitCode);
        $this->assertStringContainsString('Error: Database unavailable', $commandTester->getDisplay());
    }
}
