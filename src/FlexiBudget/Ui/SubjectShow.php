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
 * Voting subject with its status and vote form.
 */
class SubjectShow extends \Ease\TWB5\Card
{
    public function __construct(\FlexiBudget\VoteSubject $subject)
    {
        parent::__construct(null);
        $status = $subject->getVotingStatus();
        $body = $this->addItem(new \Ease\Html\DivTag(null, ['class' => 'card-body']));
        $body->addItem(new \Ease\Html\H3Tag([
            htmlspecialchars($subject->getRecordName()).' ',
            new \Ease\TWB5\Badge(\FlexiBudget\VoteSubject::getStatusString($status), \FlexiBudget\VoteSubject::getTwbStatus($status)),
        ]));
        $body->addItem(new \Ease\Html\PTag(htmlspecialchars((string) $subject->getDataValue('Description'))));

        if ($subject->getId()) {
            $body->addItem(new VoteForm($subject));
        }
    }
}
