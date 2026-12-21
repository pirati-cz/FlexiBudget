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
 * Budget for one year.
 */
class Budget extends Engine
{
    public string $keyword = 'budget';
    public string $myTable = 'Budget';
    public ?string $createColumn = 'Created';
    public array $adminColumns = ['approval_at'];

    public function __construct($identifier = null, $options = [])
    {
        $this->nameColumn = 'Name';
        parent::__construct($identifier, $options);
        $this->columns = [
            'Name' => ['type' => 'string', 'title' => _('Name')],
            'Year' => ['type' => 'int', 'title' => _('Year')],
            'Goodman' => ['type' => 'user', 'title' => _('Goodman')],
            'approval_at' => ['type' => 'date', 'title' => _('Approval At')],
        ];
    }

    /**
     * Insert the budget and create its branch in the tree.
     *
     * @param null|array<string, mixed> $data
     */
    public function insertToSQL($data = null)
    {
        $data ??= $this->getData();
        $data['Creator'] ??= (int) \Ease\Shared::user()->getMyKey();
        $id = parent::insertToSQL($data);

        if ($id) {
            $tree = new TreeData();
            $name = $data['Name'];
            $budgetNode = $tree->addNode($name.' '.$data['Year'], 'images/budget.svg', 'budget.php?id='.$id);
            $tree->addNode(sprintf(_('Incomes for %s'), $name), 'images/income.svg', 'intend.php?budget_id='.$id, $budgetNode);
            $outcomes = $tree->addNode(sprintf(_('Outcomes for %s'), $name), 'images/outcome.svg', 'intend.php?budget_id='.$id, $budgetNode, 1);
            $tree->addNode(sprintf(_('new intend for %s'), $name), 'images/intend.svg', 'intend.php?budget_id='.$id, $outcomes);
        }

        return $id;
    }
}
