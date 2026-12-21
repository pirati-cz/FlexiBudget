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

namespace FlexiBudget\Ui;

/**
 * Select one of the users.
 */
class UserSelect extends \Ease\Html\SelectTag
{
    public function __construct(string $name, int $selected = 0)
    {
        $items = [];

        foreach ((new \FlexiBudget\User())->getListing() as $user) {
            $items[$user['id']] = htmlspecialchars(trim($user['lastname'].' '.$user['firstname']) ?: (string) $user['login']);
        }

        parent::__construct($name, $items, (string) $selected, ['class' => 'form-select']);
    }
}
