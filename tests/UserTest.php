<?php

declare(strict_types=1);

/**
 * This file is part of the FlexiBudget package
 *
 * https://github.com/pirati-cz/FlexiBudget
 *
 * (c) Vítězslav Dvořák <http://vitexsoftware.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Test\FlexiBudget;

use FlexiBudget\User;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class UserTest extends TestCase
{
    #[DataProvider('logins')]
    public function testLoginAlphabet(string $login, bool $valid): void
    {
        self::assertSame($valid, User::isValidLogin($login));
    }
    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function logins(): iterable
    {
        yield 'plain' => ['vitex', true];
        yield 'diacritics' => ['Žofie.Č', true];
        yield 'e-mail' => ['a@example.com', true];
        yield 'two characters' => ['jo', true];
        yield 'one character' => ['j', false];
        yield 'too long' => [str_repeat('a', 33), false];
        yield 'space' => ['John Doe', false];
        yield 'markup' => ['<script>', false];
        yield 'quote' => ['a"b', false];
    }

    public function testSessionEndsWhenPasswordChangesOrAccountIsDisabled(): void
    {
        $session = self::account('session');
        $session->loginSuccess();
        self::assertTrue($session->refresh());

        $other = new User($session->getId());
        $other->passwordChange('another-password');
        self::assertFalse($session->refresh());

        $session->passwordChange('third-password');
        self::assertTrue($session->refresh());
        $session->updateToSQL(['id' => $session->getId(), 'enabled' => 0]);
        self::assertFalse($session->refresh());
    }

    public function testResetTokenIsSingleUseAndRateLimited(): void
    {
        $user = self::account('reset');
        $token = $user->issueResetToken();

        self::assertNotNull($token);
        self::assertNull((new User($user->getId()))->issueResetToken());
        self::assertNull(User::findByResetToken('wrong'));
        self::assertTrue(User::findByResetToken($token)->passwordChange('brand-new-password'));
        self::assertNull(User::findByResetToken($token));
    }

    public function testPasswordChangeAndRevocationVoidResetLink(): void
    {
        $user = self::account('voided');
        $token = $user->issueResetToken();
        $user->passwordChange('changed-meanwhile');
        self::assertNull(User::findByResetToken($token));

        $token = (new User($user->getId()))->issueResetToken();
        $user->revokeResetToken();
        self::assertNull(User::findByResetToken($token));
    }

    public function testExpiredResetTokenIsRefused(): void
    {
        $user = self::account('expired');
        $token = $user->issueResetToken();
        $user->updateToSQL(['id' => $user->getId(), 'reset_expires' => time() - 1]);

        self::assertNull(User::findByResetToken($token));
    }

    public function testEmailBelongsToOneAccount(): void
    {
        self::account('first');
        $second = new User();
        $second->takeData(['login' => 'second', 'email' => 'first@example.com']);

        self::assertNotNull($second->validateProfile());
    }

    public function testRecordsAreChangedOnlyByTheirPeople(): void
    {
        $creator = self::account('creator');
        $stranger = self::account('stranger');
        $admin = self::account('boss');
        $admin->setAdmin(true);
        $budget = new \FlexiBudget\Budget();
        $budget->takeData(['id' => 42, 'Creator' => $creator->getId()]);

        self::assertTrue($budget->canEdit($creator));
        self::assertFalse($budget->canEdit($stranger));
        self::assertTrue($budget->canEdit(new User($admin->getId())));

        $budget->takeData(['approval_at' => '2027-01-01']);
        self::assertFalse($budget->canEdit($creator));
        self::assertTrue($budget->canEdit(new User($admin->getId())));
    }

    public function testPasswordIsStoredAsVerifiableHash(): void
    {
        $hash = User::encryptPassword('secret123');

        self::assertNotSame('secret123', $hash);
        self::assertTrue(password_verify('secret123', $hash));
    }

    private static function account(string $login): User
    {
        $user = new User();
        $user->insertToSQL(['login' => $login, 'email' => $login.'@example.com', 'password' => User::encryptPassword('secret123'), 'settings' => '{}', 'enabled' => 1]);

        $created = new User();
        $created->loadFromSQL(['login' => $login]);

        return $created;
    }
}
