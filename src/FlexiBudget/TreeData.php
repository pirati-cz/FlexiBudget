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
 * Tree stored in tree_struct (hierarchy) and tree_data (content), usable by jsTree.
 *
 * The pid and pos columns are authoritative; lft, rgt and lvl are recalculated
 * after every change.
 */
class TreeData extends \Ease\SQL\Engine
{
    public string $myTable = 'tree_struct';

    /**
     * Direct children of a node (0 = top level).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getChildren(int $parent): array
    {
        $statement = $this->getPdo()->prepare(
            'SELECT s.id, s.lft, s.rgt, s.pid, s.pos, d.nm, d.icon, d.url FROM tree_struct s '.
            'JOIN tree_data d ON d.id = s.id WHERE s.pid = ? ORDER BY s.pos, s.id',
        );
        $statement->execute([$parent]);

        return $statement->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * @return null|array<string, mixed>
     */
    public function getNode(int $id): ?array
    {
        $statement = $this->getPdo()->prepare(
            'SELECT s.id, s.lft, s.rgt, s.pid, s.pos, d.nm, d.icon, d.url FROM tree_struct s '.
            'JOIN tree_data d ON d.id = s.id WHERE s.id = ?',
        );
        $statement->execute([$id]);

        return $statement->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * @return array<int, string> node names from the root
     */
    public function getPath(int $id): array
    {
        $path = [];

        while ($id && ($node = $this->getNode($id)) && !isset($path[$id])) {
            $path[$id] = (string) $node['nm'];
            $id = (int) $node['pid'];
        }

        return array_reverse(array_values($path));
    }

    public function addNode(string $name, string $icon = '', string $url = '', int $parent = 0, ?int $position = null): int
    {
        $this->assertParent($parent);
        $this->getFluentPDO(false, true)->insertInto('tree_data', ['nm' => $name, 'icon' => $icon, 'url' => $url])->execute();
        $id = (int) $this->getPdo()->lastInsertId();
        $this->getFluentPDO(false, true)->insertInto('tree_struct', ['id' => $id, 'lft' => 0, 'rgt' => 0, 'lvl' => 0, 'pid' => $parent, 'pos' => 0])->execute();
        $this->place($id, $parent, $position);

        return $id;
    }

    public function rename(int $id, string $name): void
    {
        $this->assertNode($id);
        $this->getFluentPDO(false, true)->update('tree_data')->set(['nm' => $name])->where('id', $id)->execute();
    }

    public function move(int $id, int $parent, ?int $position = null): void
    {
        $this->assertNode($id);
        $this->assertParent($parent);

        if ($id === $parent || \in_array($parent, $this->getDescendants($id), true)) {
            throw new \InvalidArgumentException('Node cannot be moved into itself');
        }

        $this->place($id, $parent, $position);
    }

    public function copy(int $id, int $parent, ?int $position = null): int
    {
        $node = $this->assertNode($id);
        $children = $this->getChildren($id);
        $copyId = $this->addNode((string) $node['nm'], (string) $node['icon'], (string) $node['url'], $parent, $position);

        foreach ($children as $child) {
            if ((int) $child['id'] !== $copyId) {
                $this->copy((int) $child['id'], $copyId);
            }
        }

        return $copyId;
    }

    public function remove(int $id): void
    {
        $this->assertNode($id);
        $ids = array_merge([$id], $this->getDescendants($id));
        $this->getFluentPDO(false, true)->deleteFrom('tree_struct')->where('id', $ids)->execute();
        $this->getFluentPDO(false, true)->deleteFrom('tree_data')->where('id', $ids)->execute();
        $this->reindex();
    }

    /**
     * @return array<int, int> ids of all nodes below the given one
     */
    private function getDescendants(int $id): array
    {
        $ids = [];

        foreach ($this->getChildren($id) as $child) {
            $ids = array_merge($ids, [(int) $child['id']], $this->getDescendants((int) $child['id']));
        }

        return $ids;
    }

    /**
     * @return array<string, mixed>
     */
    private function assertNode(int $id): array
    {
        $node = $this->getNode($id);

        if ($node === null) {
            throw new \InvalidArgumentException("Node {$id} does not exist");
        }

        return $node;
    }

    private function assertParent(int $parent): void
    {
        if ($parent !== 0) {
            $this->assertNode($parent);
        }
    }

    private function place(int $id, int $parent, ?int $position): void
    {
        $siblings = array_values(array_diff(array_map('intval', array_column($this->getChildren($parent), 'id')), [$id]));
        array_splice($siblings, $position ?? \count($siblings), 0, [$id]);

        foreach ($siblings as $pos => $sibling) {
            $this->getFluentPDO(false, true)->update('tree_struct')->set(['pid' => $parent, 'pos' => $pos])->where('id', $sibling)->execute();
        }

        $this->reindex();
    }

    private function reindex(int $parent = 0, int $left = 1, int $level = 0): int
    {
        foreach ($this->getChildren($parent) as $pos => $child) {
            $right = $this->reindex((int) $child['id'], $left + 1, $level + 1);
            $this->getFluentPDO(false, true)->update('tree_struct')->set(['lft' => $left, 'rgt' => $right, 'lvl' => $level, 'pos' => $pos])->where('id', (int) $child['id'])->execute();
            $left = $right + 1;
        }

        return $left;
    }
}
