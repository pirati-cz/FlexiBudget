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

use FlexiBudget\Ui\WebPage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RedirectTest extends TestCase
{
    #[DataProvider('targets')]
    public function testOnlyLocalPathsAreAccepted(string $url, bool $local): void
    {
        self::assertSame($local, WebPage::isLocalPath($url));
    }
    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function targets(): iterable
    {
        yield 'path' => ['/flexibudget/budget.php?id=1', true];
        yield 'root' => ['/', true];
        yield 'empty' => ['', false];
        yield 'absolute' => ['https://example.com/', false];
        yield 'protocol relative' => ['//example.com', false];
        yield 'backslash' => ['/\\example.com', false];
        yield 'tab' => ["/\t/example.com", false];
        yield 'newline' => ["/\n/example.com", false];
        yield 'trailing newline' => ["/index.php\n", false];
    }
}
