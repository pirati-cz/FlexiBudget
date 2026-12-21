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

use Phinx\Seed\AbstractSeed;

/**
 * Demo accounts for development. Never run it on a production database.
 */
class UserSeeder extends AbstractSeed
{
    public function run(): void
    {
        $data = [];

        foreach (['admin', 'alice', 'bob', 'carol', 'dave'] as $login) {
            $data[] = [
                'login' => $login,
                'password' => password_hash('flexibudget', \PASSWORD_DEFAULT),
                'email' => $login.'@example.com',
                'firstname' => ucfirst($login),
                'lastname' => 'Demo',
                'settings' => $login === 'admin' ? '{"admin":true}' : '{}',
                'DatCreate' => date('Y-m-d H:i:s'),
            ];
        }

        $this->table('user')->insert($data)->saveData();
    }
}
