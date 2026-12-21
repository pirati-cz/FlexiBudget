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
 * Listing of records with edit links.
 */
class RecordListing extends DataTable
{
    public function __construct(\FlexiBudget\Engine|\FlexiBudget\User $record)
    {
        $header = [_('ID')];

        foreach ($record->columns as $column) {
            $header[] = $column['title'];
        }

        $rows = [];

        foreach ($record->getListing() as $data) {
            $link = $record->keyword.'.php?id='.(int) $data['id'];
            $row = [new \Ease\Html\ATag($link, '<i class="fa fa-pen"></i> '.(int) $data['id'])];

            foreach ($record->columns as $name => $column) {
                $value = (string) ($data[$name] ?? '');
                $row[] = $column['type'] === 'user' && $value !== '' ? self::userCell((int) $value) : htmlspecialchars($value);
            }

            $rows[] = $row;
        }

        parent::__construct($header, $rows);
    }

    private static function userCell(int $userId): \Ease\Html\SpanTag
    {
        $user = new \FlexiBudget\User($userId);

        return new \Ease\Html\SpanTag([
            \FlexiBudget\User::icoLink($user),
            ' '.htmlspecialchars($user->getUserName()),
        ]);
    }
}
