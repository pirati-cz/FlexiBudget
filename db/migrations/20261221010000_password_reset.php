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
 * Password reset tokens and unique e-mail addresses.
 */
class PasswordReset extends AbstractMigration
{
    public function up(): void
    {
        $this->table('user')
            ->changeColumn('email', 'string', ['limit' => 128, 'null' => true])
            ->addColumn('reset_token', 'string', ['limit' => 64, 'null' => true])
            ->addColumn('reset_expires', 'integer', ['null' => true])
            ->update();

        $this->execute("UPDATE user SET email = NULL WHERE email = ''");

        if ($this->fetchRow('SELECT email FROM user WHERE email IS NOT NULL GROUP BY email HAVING COUNT(*) > 1')) {
            $this->output->writeln('<comment>Duplicate e-mail addresses found, unique index not created.</comment>');
        } else {
            $this->table('user')->addIndex(['email'], ['unique' => true])->update();
        }
    }
}
