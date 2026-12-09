<?php

declare(strict_types=1);
namespace Aligent\Pci4Compatibility\Test\Integration;

use Aligent\Pci4Compatibility\Console\DisableInactiveAccounts;
use Magento\Framework\Console\Cli;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DataFixtureStorageManager;
use Magento\TestFramework\ObjectManager;
use Magento\User\Model\ResourceModel\User as UserResource;
use Magento\User\Test\Fixture\User as UserFixture;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;

/**
 * Run the aligent:pci4:disable-inactive-accounts command end to end
 *
 * @see https://github.com/aligent/magento2-pci-4-compatibility/issues/25
 */
class DisableInactiveAccountsCommandTest extends TestCase
{
    /**
     * Ensure the command disables inactive accounts, prints its messages and exits successfully
     *
     * @return void
     */
    #[DataFixture(UserFixture::class, ['logdate' => '2020-01-01 00:00:00'], 'inactive_user')]
    public function testCommandDisablesInactiveAccounts(): void
    {
        $objectManager = ObjectManager::getInstance();
        $commandTester = new CommandTester($objectManager->create(DisableInactiveAccounts::class));

        $exitCode = $commandTester->execute([]);
        $display = $commandTester->getDisplay();

        $this->assertSame(Cli::RETURN_SUCCESS, $exitCode, $display);
        $this->assertStringContainsString('Disabling any admin accounts with 90 days of inactivity', $display);
        $this->assertStringContainsString('Disabling of accounts complete', $display);

        $username = DataFixtureStorageManager::getStorage()->get('inactive_user')->getUsername();
        $userData = $objectManager->create(UserResource::class)->loadByUsername($username);
        $this->assertSame(
            0,
            (int)($userData['is_active'] ?? 1),
            "Inactive admin account $username was not disabled."
        );
    }
}
