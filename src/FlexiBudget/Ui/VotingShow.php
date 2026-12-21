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
 * Users grouped by their vote.
 */
class VotingShow extends \Ease\TWB5\Row
{
    public function __construct(\FlexiBudget\VoteSubject $subject)
    {
        parent::__construct();
        $results = $subject->getAllResults();
        $columns = [
            \FlexiBudget\VoteSubject::NEEDVOTE => _('Not yet'),
            \FlexiBudget\VoteSubject::ACCEPTED => _('Yes'),
            \FlexiBudget\VoteSubject::DENIED => _('No'),
            \FlexiBudget\VoteSubject::ABSTAIN => _('Abstain'),
        ];
        $voters = array_fill_keys(array_keys($columns), []);

        foreach ((new \FlexiBudget\User())->getListing() as $user) {
            $voters[$results[(int) $user['id']] ?? \FlexiBudget\VoteSubject::NEEDVOTE][] = \FlexiBudget\User::icoLink((int) $user['id']);
        }

        foreach ($columns as $status => $title) {
            $this->addColumn(3, new \Ease\TWB5\Card([
                new \Ease\Html\DivTag([$title.' ', new \Ease\TWB5\Badge((string) \count($voters[$status]), \FlexiBudget\VoteSubject::getTwbStatus($status))], ['class' => 'card-header']),
                new \Ease\Html\DivTag($voters[$status], ['class' => 'card-body']),
            ]));
        }
    }
}
