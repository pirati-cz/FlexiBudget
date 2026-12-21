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

    public function testPasswordIsStoredAsVerifiableHash(): void
    {
        $hash = User::encryptPassword('secret123');

        self::assertNotSame('secret123', $hash);
        self::assertTrue(password_verify('secret123', $hash));
    }
}
