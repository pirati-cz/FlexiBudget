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
 * Cast a vote.
 */
class VoteForm extends \Ease\TWB5\Form
{
    public function __construct(\FlexiBudget\VoteSubject $subject)
    {
        parent::__construct(['method' => 'post', 'action' => 'vote.php']);
        $this->addItem(new \Ease\Html\InputHiddenTag('subject', $subject->keyword));
        $this->addItem(new \Ease\Html\InputHiddenTag('id', (string) $subject->getId()));
        $current = $subject->getStatusForVoter((int) \Ease\Shared::user()->getUserID());
        $this->addItem(new \Ease\TWB5\FormGroup(_('Your vote'), new VoteOptions('vote', $current)));
        $this->addItem(new \Ease\TWB5\SubmitButton(_('Vote'), 'warning'));
    }
}
