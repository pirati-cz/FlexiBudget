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
 * Common ancestor of database records.
 */
class Engine extends \Ease\SQL\Engine
{
    // Ease serializes these with status messages, so they need a value.
    public ?string $createColumn = null;
    public ?string $lastModifiedColumn = null;

    /**
     * Name of record type used in page URLs.
     */
    public string $keyword = '';

    /**
     * Editable columns: name => [type, title].
     *
     * @var array<string, array{type: string, title: string}>
     */
    public array $columns = [];

    /**
     * Columns only an administrator may change.
     *
     * @var array<int, string>
     */
    public array $adminColumns = [];

    public function __construct($identifier = null, $options = [])
    {
        parent::__construct(null, $options);

        if (!empty($identifier)) {
            if (\is_array($identifier)) {
                $this->takeData($identifier);
            } else {
                $this->loadFromSQL((int) $identifier);
            }
        }
    }

    /**
     * New records may be created by anyone, existing ones are changed by
     * their creator, their goodman or an administrator. Once approved, only
     * an administrator may touch them.
     */
    public function canEdit(User $user): bool
    {
        if (!$this->getId()) {
            return (bool) $user->getId();
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($this->adminColumns && $this->getDataValue('approval_at')) {
            return false;
        }

        return $user->getId() && \in_array($user->getId(), [(int) $this->getDataValue('Creator'), (int) $this->getDataValue('Goodman')], true);
    }

    public function isEditableColumn(string $name): bool
    {
        if (!\in_array($name, $this->adminColumns, true)) {
            return true;
        }

        $user = \Ease\Shared::user();

        return $user instanceof User && $user->isAdmin();
    }

    /**
     * Accept only editable columns from a submitted form.
     *
     * @param array<string, mixed> $form
     */
    public function takeForm(array $form): void
    {
        foreach ($this->columns as $name => $column) {
            if (!\array_key_exists($name, $form) || \is_array($form[$name]) || !$this->isEditableColumn($name)) {
                continue;
            }

            $value = trim((string) $form[$name]);

            if ($value === '') {
                $value = null;
            } elseif (\in_array($column['type'], ['int', 'user'], true)) {
                $value = (int) $value;
            } elseif ($column['type'] === 'bool') {
                $value = (int) (bool) $value;
            }

            $this->setDataValue($name, $value);
        }
    }

    /**
     * Save the record, reporting problems to the user.
     */
    public function save(): bool
    {
        if (empty($this->getDataValue($this->nameColumn))) {
            $this->addStatusMessage(_('Name is required'), 'warning');

            return false;
        }

        try {
            if (!$this->saveToSQL()) {
                return false;
            }
        } catch (\Exception $exc) {
            $this->addStatusMessage(htmlspecialchars($exc->getMessage()), 'error');

            return false;
        }

        $this->addStatusMessage(sprintf(_('%s saved'), htmlspecialchars($this->getRecordName())), 'success');

        return true;
    }

    /**
     * All records of the table.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getListing(): array
    {
        return $this->listingQuery()->orderBy($this->getKeyColumn())->fetchAll();
    }

    public function getId(): int
    {
        return (int) $this->getMyKey();
    }

    public function getRecordName(): string
    {
        return (string) $this->getDataValue($this->nameColumn);
    }

    public function delete(): bool
    {
        if (!$this->getId()) {
            return false;
        }

        $name = $this->getRecordName();

        if ($this->deleteFromSQL([$this->getKeyColumn() => $this->getId()])) {
            $this->addStatusMessage(sprintf(_('%s deleted'), htmlspecialchars($name)), 'success');

            return true;
        }

        return false;
    }
}
