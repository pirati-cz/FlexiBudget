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

use FlexiBudget\TreeData;
use PHPUnit\Framework\TestCase;

/**
 * Runs against the SQLite database prepared by tests/bootstrap.php.
 */
final class TreeDataTest extends TestCase
{
    public function testCreateMoveCopyAndRemove(): void
    {
        $tree = new TreeData();
        $root = $tree->addNode('root');
        $first = $tree->addNode('first', '', '', $root);
        $second = $tree->addNode('second', '', '', $root);

        $tree->move($second, $root, 0);
        self::assertSame(['second', 'first'], array_column($tree->getChildren($root), 'nm'));

        $copy = $tree->copy($root, 0);
        self::assertCount(2, $tree->getChildren($copy));

        $tree->rename($first, 'renamed');
        self::assertSame(['root', 'renamed'], $tree->getPath($first));

        $tree->remove($root);
        self::assertNull($tree->getNode($first));
        self::assertNotNull($tree->getNode($copy));
    }

    public function testNodeCannotBeMovedIntoItsChild(): void
    {
        $tree = new TreeData();
        $parent = $tree->addNode('parent');
        $child = $tree->addNode('child', '', '', $parent);

        $this->expectException(\InvalidArgumentException::class);
        $tree->move($parent, $child);
    }
}
