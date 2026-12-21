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

use Phinx\Migration\AbstractMigration;

/**
 * Local password login and SQL reserved words cleanup.
 */
class LocalLogin extends AbstractMigration
{
    public function change(): void
    {
        $this->table('user')
            ->changeColumn('password', 'string', ['limit' => 250, 'null' => true])
            ->addColumn('enabled', 'boolean', ['default' => true])
            ->addIndex(['login'], ['unique' => true])
            ->update();

        $this->table('Intend')->renameColumn('Limit', 'amount')->update();
        $this->table('BudgetRecord')->renameColumn('Limit', 'amount')->update();
        $this->table('Voting')->renameColumn('when', 'voted_at')->update();
    }
}
