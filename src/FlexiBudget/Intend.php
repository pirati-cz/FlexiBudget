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

namespace FlexiBudget;

/**
 * Intention to spend money, subject of voting.
 */
class Intend extends VoteSubject
{
    public string $keyword = 'intend';
    public string $myTable = 'Intend';
    public ?string $createColumn = 'Created';
    public array $adminColumns = ['approval_at'];

    public function __construct($identifier = null, $options = [])
    {
        $this->nameColumn = 'Name';
        parent::__construct($identifier, $options);
        $this->columns = [
            'Name' => ['type' => 'string', 'title' => _('Name')],
            'Description' => ['type' => 'string', 'title' => _('Description')],
            'amount' => ['type' => 'decimal', 'title' => _('Limit')],
            'Goodman' => ['type' => 'user', 'title' => _('Goodman')],
            'Begin' => ['type' => 'date', 'title' => _('Valid From')],
            'End' => ['type' => 'date', 'title' => _('Valid To')],
            'AcceptURL' => ['type' => 'url', 'title' => _('Accept URL')],
            'approval_at' => ['type' => 'date', 'title' => _('Approval At')],
        ];
    }

    public function insertToSQL($data = null)
    {
        $data ??= $this->getData();
        $data['Creator'] ??= (int) \Ease\Shared::user()->getMyKey();

        return parent::insertToSQL($data);
    }
}
