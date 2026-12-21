<?php

declare(strict_types=1);

namespace Test\FlexiBudget;

use FlexiBudget\Ui\WebPage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RedirectTest extends TestCase
{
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

    #[DataProvider('targets')]
    public function testOnlyLocalPathsAreAccepted(string $url, bool $local): void
    {
        self::assertSame($local, WebPage::isLocalPath($url));
    }
}
