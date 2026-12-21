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
 * Form built from the editable columns of a record.
 */
class RecordForm extends \Ease\TWB5\Form
{
    public function __construct(\FlexiBudget\Engine|\FlexiBudget\User $record, array $formProperties = [])
    {
        parent::__construct($formProperties + ['method' => 'post']);

        foreach ($record->columns as $name => $column) {
            if ($record instanceof \FlexiBudget\Engine && !$record->isEditableColumn($name)) {
                continue;
            }

            $value = (string) $record->getDataValue($name);
            $escaped = htmlspecialchars($value);

            switch ($column['type']) {
                case 'bool':
                    $this->addItem(new \Ease\Html\DivTag([
                        new \Ease\Html\InputTag($name, '1', ['type' => 'checkbox', 'class' => 'form-check-input', 'id' => $name] + ($value ? ['checked' => 'checked'] : [])),
                        new \Ease\Html\LabelTag($name, $column['title'], ['class' => 'form-check-label']),
                    ], ['class' => 'form-check form-switch mb-3']));

                    continue 2;
                case 'user':
                    $input = new UserSelect($name, (int) ($value ?: \Ease\Shared::user()->getUserID()));

                    break;
                case 'password':
                    $input = new \Ease\Html\InputTag($name, '', ['type' => 'password', 'autocomplete' => 'new-password']);

                    break;
                case 'int':
                    $input = new \Ease\Html\InputTag($name, $escaped === '' ? date('Y') : $escaped, ['type' => 'number']);

                    break;
                case 'decimal':
                    $input = new \Ease\Html\InputTag($name, $escaped, ['type' => 'number', 'step' => '0.01']);

                    break;
                case 'date':
                    $input = new \Ease\Html\InputTag($name, substr($escaped, 0, 10), ['type' => 'date']);

                    break;
                case 'email':
                case 'url':
                    $input = new \Ease\Html\InputTag($name, $escaped, ['type' => $column['type']]);

                    break;

                default:
                    $input = new \Ease\Html\InputTag($name, $escaped, ['type' => 'text']);
            }

            $this->addItem(new \Ease\TWB5\FormGroup($column['title'], $input));
        }

        $this->addItem(new \Ease\TWB5\SubmitButton(_('Save'), 'success'));
    }
}
