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

use FlexiBudget\VoteSubject;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class VoteSubjectTest extends TestCase
{
    #[DataProvider('statuses')]
    public function testBootstrapContext(string $status, string $context): void
    {
        self::assertSame($context, VoteSubject::getTwbStatus($status));
    }
    /**
     * @return iterable<int, array{string, string}>
     */
    public static function statuses(): iterable
    {
        yield [VoteSubject::ACCEPTED, 'success'];
        yield [VoteSubject::DENIED, 'danger'];
        yield [VoteSubject::ABSTAIN, 'info'];
        yield [VoteSubject::NEEDVOTE, 'secondary'];
        yield ['unknown', 'secondary'];
    }
}
