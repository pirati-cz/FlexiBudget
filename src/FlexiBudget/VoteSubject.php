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
 * Record users can vote about.
 */
class VoteSubject extends Engine
{
    public const ACCEPTED = 'accepted';
    public const DENIED = 'denied';
    public const NEEDVOTE = 'needvote';
    public const ABSTAIN = 'abstain';

    /**
     * Bootstrap context class for voting status.
     */
    public static function getTwbStatus(string $status): string
    {
        return [
            self::ACCEPTED => 'success',
            self::DENIED => 'danger',
            self::ABSTAIN => 'info',
        ][$status] ?? 'secondary';
    }

    public static function getStatusString(string $status): string
    {
        return [
            self::ACCEPTED => _('Accepted'),
            self::DENIED => _('Denied'),
            self::ABSTAIN => _('Abstain on resolution'),
        ][$status] ?? _('Need vote');
    }

    /**
     * Status of each voter who already voted.
     *
     * @return array<int, string> user id => status
     */
    public function getAllResults(): array
    {
        $results = [];
        $votes = $this->getFluentPDO()->from('Voting')->where(['subject' => static::class, 'subject_id' => $this->getId()])->fetchAll();

        foreach ($votes as $vote) {
            $results[(int) $vote['user_id']] = self::voteToStatus($vote['vote']);
        }

        return $results;
    }

    public function getStatusForVoter(int $voterId): string
    {
        return $this->getAllResults()[$voterId] ?? self::NEEDVOTE;
    }

    /**
     * Majority of yes/no votes decides.
     */
    public function getVotingStatus(): string
    {
        $tally = array_count_values($this->getAllResults());
        $yes = $tally[self::ACCEPTED] ?? 0;
        $no = $tally[self::DENIED] ?? 0;

        if ($yes === $no) {
            return self::NEEDVOTE;
        }

        return $yes > $no ? self::ACCEPTED : self::DENIED;
    }

    /**
     * Store (or replace) vote of the logged in user.
     *
     * @param string $vote '1' yes, '0' no, '' abstain
     */
    public function saveVote(string $vote): bool
    {
        if (!$this->getId() || !\in_array($vote, ['1', '0', ''], true)) {
            return false;
        }

        $record = [
            'subject' => static::class,
            'subject_id' => $this->getId(),
            'user_id' => (int) \Ease\Shared::user()->getMyKey(),
        ];
        $this->getFluentPDO(false, true)->deleteFrom('Voting')->where($record)->execute();

        return (bool) $this->getFluentPDO(false, true)->insertInto('Voting', $record + [
            'vote' => $vote === '' ? null : (int) $vote,
            'voted_at' => date('Y-m-d H:i:s'),
        ])->execute();
    }

    private static function voteToStatus(mixed $vote): string
    {
        if ($vote === null || $vote === '') {
            return self::ABSTAIN;
        }

        return (int) $vote ? self::ACCEPTED : self::DENIED;
    }
}
