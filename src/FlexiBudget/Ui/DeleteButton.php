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
 * Delete a record by a confirmed POST request.
 */
class DeleteButton extends \Ease\Html\Form
{
    public function __construct(int $id)
    {
        parent::__construct(['method' => 'post', 'class' => 'mt-3', 'onsubmit' => 'return confirm('.htmlspecialchars((string) json_encode(_('Really delete ?'))).')']);
        $this->addItem(new \Ease\Html\InputHiddenTag('id', (string) $id));
        $this->addItem(new \Ease\Html\ButtonTag('<i class="fa fa-trash"></i> '._('Delete'), ['type' => 'submit', 'name' => 'delete', 'value' => '1', 'class' => 'btn btn-danger']));
    }
}
