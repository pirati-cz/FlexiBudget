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
 * Vote choices.
 */
class VoteOptions extends \Ease\Html\SelectTag
{
    public function __construct(string $name, string $status)
    {
        $selected = [\FlexiBudget\VoteSubject::ACCEPTED => '1', \FlexiBudget\VoteSubject::DENIED => '0'][$status] ?? '';
        parent::__construct($name, ['' => _('Abstain'), '1' => _('Yes'), '0' => _('No')], $selected, ['class' => 'form-select']);
    }
}
